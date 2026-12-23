<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\PlatformInstaller;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * First setup of a fresh production database:
 *
 *   docker exec -it nexus-php-app php artisan platform:install
 *
 * The password is only ever prompted for: an option would leave it in the shell history.
 */
class InstallPlatform extends Command
{
    protected $signature = 'platform:install
        {--community= : Name of the first community}
        {--slug= : Its address, e.g. "amal" for /amal}
        {--timezone= : Its timezone, e.g. Africa/Cairo}
        {--name= : Full name of the platform administrator}
        {--email= : Email the administrator signs in with}';

    protected $description = 'Create the platform, its first community and its administrator on a fresh database';

    public function handle(PlatformInstaller $installer): int
    {
        if ($installer->isInstalled()) {
            $this->error('A platform administrator already exists. Nothing was changed.');

            return self::FAILURE;
        }
        if (! $this->input->isInteractive()) {
            $this->error('Run this in a terminal (docker exec -it): it asks for a password.');

            return self::FAILURE;
        }

        $data = [
            'community' => $this->value('community', 'Name of the first community'),
            'slug' => $this->value('slug', 'Its address in the URL (a-z, 0-9 and dashes)'),
            'timezone' => $this->value('timezone', 'Its timezone (e.g. Africa/Cairo)'),
            'name' => $this->value('name', 'Full name of the administrator'),
            'email' => strtolower($this->value('email', 'Email of the administrator')),
            'password' => (string) $this->secret('Password (12+ characters: upper and lower case, a number, a symbol)'),
        ];
        $data['password_confirmation'] = (string) $this->secret('Repeat the password');

        $errors = $this->errors($data);
        if ($errors !== []) {
            foreach ($errors as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        try {
            $installer->install($data);
        } catch (QueryException $e) {
            // Its own message lists the values, the password hash among them.
            $this->error('Nothing was created. Database error: ' . $e->getPrevious()?->getMessage());

            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('Nothing was created: ' . $e->getMessage());

            return self::FAILURE;
        }

        $base = rtrim(\App\Core\TenantContext::getFrontendUrl(), '/');
        $this->info("Done. Sign in at {$base}/{$data['slug']}/login as {$data['email']}, then turn on two-factor authentication.");

        return self::SUCCESS;
    }

    private function value(string $option, string $question): string
    {
        return trim((string) ($this->option($option) ?? $this->ask($question)));
    }

    /** @return string[] */
    private function errors(array $data): array
    {
        return Validator::make($data, [
            'community' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'min:3', 'max:50', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
            'timezone' => ['required', 'timezone:all'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ])->errors()->all();
    }
}
