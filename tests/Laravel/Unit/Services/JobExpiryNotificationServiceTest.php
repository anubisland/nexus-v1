<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Services\JobExpiryNotificationService;
use App\Models\JobVacancy;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Mockery;

/**
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class JobExpiryNotificationServiceTest extends TestCase
{
    // ── notifyExpiringSoon ───────────────────────────────────────

    public function test_notifyExpiringSoon_returns_zero_when_no_expiring_vacancies(): void
    {
        $builder = Mockery::mock();
        $builder->shouldReceive('where')->andReturnSelf();
        $builder->shouldReceive('whereNotNull')->andReturnSelf();
        $builder->shouldReceive('whereBetween')->andReturnSelf();
        $builder->shouldReceive('whereNull')->andReturnSelf();
        $builder->shouldReceive('get')->andReturn(collect([]));

        $mock = Mockery::mock('alias:' . JobVacancy::class);
        $mock->shouldReceive('with')->andReturn($builder);

        $result = JobExpiryNotificationService::notifyExpiringSoon();
        $this->assertSame(0, $result);
    }

    public function test_notifyExpiringSoon_sends_in_app_notification(): void
    {
        $creator = new User();
        $creator->id = 5;
        $creator->first_name = 'John';
        $creator->last_name = 'Doe';
        $creator->email = 'john@example.com';

        $vacancy = Mockery::mock();
        $vacancy->id = 10;
        $vacancy->title = 'Developer';
        $vacancy->user_id = 5;
        $vacancy->creator = $creator;
        $vacancy->deadline = now()->addDays(3);
        $vacancy->shouldReceive('getAttribute')->with('deadline')->andReturn(now()->addDays(3));

        $builder = Mockery::mock();
        $builder->shouldReceive('where')->andReturnSelf();
        $builder->shouldReceive('whereNotNull')->andReturnSelf();
        $builder->shouldReceive('whereBetween')->andReturnSelf();
        $builder->shouldReceive('whereNull')->andReturnSelf();
        // The service iterates every active tenant; return the vacancy for the first only.
        $builder->shouldReceive('get')->andReturn(collect([$vacancy]), collect([]));

        $mock = Mockery::mock('alias:' . JobVacancy::class);
        $mock->shouldReceive('with')->andReturn($builder);

        $notifMock = Mockery::mock('alias:' . Notification::class);
        $notifMock->shouldReceive('createNotification')->once()->with(
            5,
            Mockery::on(fn($msg) => str_contains($msg, 'Developer') && str_contains($msg, 'expires')),
            '/jobs/10',
            'job_expiry'
        );

        $this->mockMailer()->shouldReceive('send')->once()->andReturn(true);

        $result = JobExpiryNotificationService::notifyExpiringSoon();
        $this->assertSame(1, $result);
    }

    public function test_notifyExpiringSoon_sends_email_to_creator(): void
    {
        $creator = new User();
        $creator->id = 5;
        $creator->first_name = 'John';
        $creator->last_name = 'Doe';
        $creator->email = 'john@example.com';

        $vacancy = Mockery::mock();
        $vacancy->id = 10;
        $vacancy->title = 'Designer';
        $vacancy->user_id = 5;
        $vacancy->creator = $creator;
        $vacancy->deadline = now()->addDays(5);
        $vacancy->shouldReceive('getAttribute')->with('deadline')->andReturn(now()->addDays(5));

        $builder = Mockery::mock();
        $builder->shouldReceive('where')->andReturnSelf();
        $builder->shouldReceive('whereNotNull')->andReturnSelf();
        $builder->shouldReceive('whereBetween')->andReturnSelf();
        $builder->shouldReceive('whereNull')->andReturnSelf();
        // The service iterates every active tenant; return the vacancy for the first only.
        $builder->shouldReceive('get')->andReturn(collect([$vacancy]), collect([]));

        $mock = Mockery::mock('alias:' . JobVacancy::class);
        $mock->shouldReceive('with')->andReturn($builder);

        $notifMock = Mockery::mock('alias:' . Notification::class);
        $notifMock->shouldReceive('createNotification')->once();

        // Email goes out via App\Core\Mailer (Mail facade no longer used).
        $this->mockMailer()->shouldReceive('send')->once()->withArgs(function ($to, $subject, $html) {
            return $to === 'john@example.com'
                && str_contains($subject, 'Designer')
                && str_contains($html, '/jobs/10');
        })->andReturn(true);

        $result = JobExpiryNotificationService::notifyExpiringSoon();
        $this->assertSame(1, $result);
    }

    public function test_notifyExpiringSoon_returns_zero_on_outer_exception(): void
    {
        Log::shouldReceive('error')->once();

        $mock = Mockery::mock('alias:' . JobVacancy::class);
        $mock->shouldReceive('with')->andThrow(new \Exception('DB error'));

        $result = JobExpiryNotificationService::notifyExpiringSoon();
        $this->assertSame(0, $result);
    }

    public function test_notifyExpiringSoon_continues_on_individual_vacancy_failure(): void
    {
        Log::shouldReceive('warning')->once();
        Log::shouldReceive('error')->never();

        $vacancy = Mockery::mock();
        $vacancy->id = 10;
        $vacancy->title = 'Developer';
        $vacancy->user_id = 5; // triggers Notification call
        $vacancy->creator = null;
        $vacancy->deadline = now()->addDays(3);

        $builder = Mockery::mock();
        $builder->shouldReceive('where')->andReturnSelf();
        $builder->shouldReceive('whereNotNull')->andReturnSelf();
        $builder->shouldReceive('whereBetween')->andReturnSelf();
        $builder->shouldReceive('whereNull')->andReturnSelf();
        // The service iterates every active tenant; return the vacancy for the first only.
        $builder->shouldReceive('get')->andReturn(collect([$vacancy]), collect([]));

        $mock = Mockery::mock('alias:' . JobVacancy::class);
        $mock->shouldReceive('with')->andReturn($builder);

        // Notification throws — inner catch logs warning and continues
        $notifMock = Mockery::mock('alias:' . Notification::class);
        $notifMock->shouldReceive('createNotification')->andThrow(new \RuntimeException('DB error'));

        $result = JobExpiryNotificationService::notifyExpiringSoon();
        $this->assertIsInt($result);
    }

    /** Replace Mailer::forCurrentTenant() with a mock mailer instance. */
    private function mockMailer(): \Mockery\MockInterface
    {
        $mailer = Mockery::mock();
        Mockery::mock('alias:' . \App\Core\Mailer::class)
            ->shouldReceive('forCurrentTenant')
            ->andReturn($mailer);

        return $mailer;
    }

    public function test_notifyExpiringSoon_returns_integer_type(): void
    {
        $result = JobExpiryNotificationService::notifyExpiringSoon();
        $this->assertIsInt($result);
    }
}
