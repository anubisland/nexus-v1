<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Hand-written Arabic demo content for the local test tenant
 * (hour-timebank, tenant_id=2): a local-charity time bank.
 *
 * Idempotent: members are keyed on (tenant_id, email), listings and
 * events on (tenant_id, title). Every query is scoped to tenant 2.
 */
class ArabicDemoSeeder extends Seeder
{
    private const TENANT_ID = 2;

    public function run(): void
    {
        $this->removeFakerRows();

        $userIds = $this->seedMembers();
        $categoryIds = DB::table('categories')
            ->where('tenant_id', self::TENANT_ID)
            ->pluck('id', 'slug');

        $this->seedListings($userIds, $categoryIds);
        $this->seedEvents($userIds, $categoryIds);
    }

    /**
     * Remove lorem-ipsum rows left by earlier Faker seeding — tenant 2 only.
     * Faker members have emails like "u<hex>_name@example.org".
     */
    private function removeFakerRows(): void
    {
        $fakerUserIds = DB::table('users')
            ->where('tenant_id', self::TENANT_ID)
            ->where('email', 'like', 'u%\_%@example.%')
            ->pluck('id');

        DB::table('listings')->where('tenant_id', self::TENANT_ID)
            ->whereIn('user_id', $fakerUserIds)->delete();
        DB::table('events')->where('tenant_id', self::TENANT_ID)
            ->whereIn('user_id', $fakerUserIds)->delete();
        DB::table('users')->where('tenant_id', self::TENANT_ID)
            ->whereIn('id', $fakerUserIds)->delete();
    }

    /** @return array<string, int> email => user id */
    private function seedMembers(): array
    {
        $members = [
            ['أحمد', 'السيد', 'ahmed', 'معلم متقاعد يحب مساعدة الطلاب في الرياضيات.'],
            ['فاطمة', 'حسن', 'fatma', 'خياطة وأم لثلاثة أطفال، أتطوع في الجمعية منذ سنوات.'],
            ['محمود', 'عبد الله', 'mahmoud', 'فني صيانة أجهزة منزلية.'],
            ['مريم', 'إبراهيم', 'mariam', 'ممرضة، أحب تقديم ورش الإسعافات الأولية.'],
            ['يوسف', 'علي', 'youssef', 'طالب جامعي أملك دراجة نارية للتوصيل.'],
            ['خديجة', 'محمد', 'khadija', 'أطبخ للأسر المحتاجة في المناسبات.'],
            ['عمر', 'مصطفى', 'omar', 'حافظ للقرآن وأعلّم الأطفال التجويد.'],
            ['سارة', 'أحمد', 'sara', 'مصممة جرافيك أساعد الجمعيات في منشوراتها.'],
            ['حسن', 'منصور', 'hassan', 'نجار وأحب إصلاح أثاث الجيران.'],
            ['نور', 'عادل', 'nour', 'معلمة لغة إنجليزية للمرحلة الابتدائية.'],
            ['إبراهيم', 'سالم', 'ibrahim', 'سائق متقاعد أوصل كبار السن لمواعيدهم.'],
            ['زينب', 'كمال', 'zainab', 'منسقة متطوعين في جمعية الحي الخيرية.'],
        ];

        $ids = [];
        foreach ($members as [$first, $last, $handle, $bio]) {
            $email = $handle . '@hour-timebank.test';
            // Query builder, not the User model: the model's tenant scope
            // resolves to the fallback tenant during console seeding.
            $existingId = DB::table('users')
                ->where('tenant_id', self::TENANT_ID)
                ->where('email', $email)
                ->value('id');

            if ($existingId !== null) {
                $ids[$email] = (int) $existingId;
                continue;
            }

            $user = User::factory()->forTenant(self::TENANT_ID)->create([
                'first_name' => $first,
                'last_name'  => $last,
                'name'       => $first . ' ' . $last,
                'email'      => $email,
                'bio'        => $bio,
                'location'   => 'حي النور',
                'phone'      => null,
            ]);

            $ids[$email] = $user->id;
        }

        return $ids;
    }

    /**
     * @param array<string, int> $userIds
     * @param \Illuminate\Support\Collection<string, int> $categoryIds
     */
    private function seedListings(array $userIds, $categoryIds): void
    {
        // [owner handle, type, category slug, hours, title, description]
        $listings = [
            ['omar', 'offer', 'education-tutoring', 2, 'تعليم القرآن للأطفال', 'حلقة أسبوعية لتحفيظ الأطفال قصار السور مع أحكام التجويد المبسطة، في مسجد الحي أو عبر الإنترنت.'],
            ['ahmed', 'offer', 'education-tutoring', 1.5, 'دروس تقوية في الرياضيات', 'أساعد طلاب المرحلتين الإعدادية والثانوية في فهم الدروس وحل الواجبات والاستعداد للامتحانات.'],
            ['nour', 'offer', 'education-tutoring', 1, 'دروس لغة إنجليزية للمبتدئين', 'محادثة وقراءة للأطفال من ٨ إلى ١٢ سنة بأسلوب ممتع.'],
            ['mahmoud', 'offer', 'technology', 2, 'إصلاح الأجهزة المنزلية', 'صيانة الغسالات والثلاجات والمراوح البسيطة في منزلك، مع توضيح سبب العطل.'],
            ['youssef', 'offer', 'transport', 1, 'توصيل الأدوية لكبار السن', 'أستلم الأدوية من الصيدلية وأوصلها للمنزل لكبار السن والمرضى في الحي.'],
            ['fatma', 'offer', 'creative-arts', 2, 'خياطة وتعديل الملابس', 'تقصير وتضييق الملابس وإصلاح الملابس المدرسية للأطفال.'],
            ['khadija', 'offer', 'community', 3, 'طبخ وجبات للأسر المحتاجة', 'أطبخ وجبات منزلية للأسر المتعففة والمرضى، بالتنسيق مع الجمعية.'],
            ['mariam', 'offer', 'health-wellness', 1, 'قياس الضغط والسكر في المنزل', 'زيارات منزلية لكبار السن لقياس الضغط والسكر وتنظيم مواعيد الدواء.'],
            ['hassan', 'offer', 'home-garden', 2, 'إصلاح الأثاث الخشبي', 'تصليح الكراسي والأبواب والخزائن وتركيب الرفوف.'],
            ['sara', 'offer', 'professional-services', 2, 'تصميم منشورات للجمعيات الخيرية', 'تصميم إعلانات الحملات الخيرية والفعاليات لمواقع التواصل.'],
            ['zainab', 'request', 'community', 2, 'مساعدة كبار السن في التسوق', 'نحتاج متطوعين لمرافقة كبار السن إلى السوق مرة أسبوعياً وحمل المشتريات.'],
            ['ibrahim', 'request', 'technology', 1, 'مساعدة في استخدام الهاتف الذكي', 'أحتاج من يعلمني إجراء مكالمات الفيديو مع أحفادي واستخدام تطبيقات البنك.'],
            ['fatma', 'request', 'education-tutoring', 1.5, 'مدرس علوم لطالبة في الصف الثالث', 'ابنتي تحتاج مساعدة في مادة العلوم مرتين أسبوعياً.'],
            ['khadija', 'request', 'transport', 1, 'توصيل وجبات إلى الأسر', 'أحتاج متطوعاً بسيارة لتوصيل الوجبات المطبوخة يوم الخميس.'],
            ['zainab', 'request', 'home-garden', 3, 'طلاء غرفة لأسرة متعففة', 'نبحث عن متطوعين لطلاء غرفة أطفال في منزل أسرة تدعمها الجمعية، والدهان متوفر.'],
        ];

        foreach ($listings as [$handle, $type, $slug, $hours, $title, $description]) {
            DB::table('listings')->updateOrInsert(
                ['tenant_id' => self::TENANT_ID, 'title' => $title],
                [
                    'user_id'        => $userIds[$handle . '@hour-timebank.test'],
                    'category_id'    => $categoryIds[$slug] ?? null,
                    'description'    => $description,
                    'type'           => $type,
                    'status'         => 'active',
                    'location'       => 'حي النور',
                    'price'          => $hours,
                    'hours_estimate' => $hours,
                    'service_type'   => 'in-person',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
            );
        }
    }

    /**
     * @param array<string, int> $userIds
     * @param \Illuminate\Support\Collection<string, int> $categoryIds
     */
    private function seedEvents(array $userIds, $categoryIds): void
    {
        // [organiser handle, days from now, start hour, duration hours, title, location, description]
        $events = [
            ['zainab', 7, 9, 4, 'يوم تطوعي لتنظيف الحي', 'ساحة الحي الرئيسية', 'نلتقي لتنظيف الشوارع وزراعة الأشجار وطلاء الأرصفة. الأدوات متوفرة.'],
            ['khadija', 14, 16, 3, 'توزيع سلال رمضان', 'مقر الجمعية الخيرية', 'تعبئة وتوزيع السلال الغذائية على الأسر المسجلة لدى الجمعية.'],
            ['mariam', 10, 18, 2, 'ورشة إسعافات أولية', 'قاعة المركز المجتمعي', 'تدريب عملي على الإنعاش القلبي والتعامل مع الحروق والجروح.'],
            ['omar', 21, 17, 2, 'مسابقة حفظ القرآن للأطفال', 'مسجد الحي', 'مسابقة سنوية مع جوائز رمزية لجميع المشاركين.'],
            ['zainab', 28, 10, 5, 'حملة التبرع بالدم', 'المركز الصحي بالحي', 'بالتعاون مع بنك الدم، كل متبرع يحصل على فحص مجاني.'],
            ['fatma', 18, 11, 3, 'معرض ملابس العيد المجانية', 'مقر الجمعية الخيرية', 'توزيع ملابس جديدة ومستعملة بحالة جيدة على أطفال الأسر المحتاجة.'],
            ['ahmed', 12, 17, 2, 'لقاء تعريفي ببنك الوقت', 'قاعة المركز المجتمعي', 'شرح فكرة تبادل الساعات وكيفية نشر عرض أو طلب.'],
            ['ibrahim', 35, 9, 3, 'زيارة دار المسنين', 'دار رعاية المسنين', 'زيارة جماعية لقضاء وقت مع كبار السن وتقديم الهدايا.'],
        ];

        foreach ($events as [$handle, $days, $hour, $duration, $title, $location, $description]) {
            $start = now()->addDays($days)->setTime($hour, 0);
            DB::table('events')->updateOrInsert(
                ['tenant_id' => self::TENANT_ID, 'title' => $title],
                [
                    'user_id'       => $userIds[$handle . '@hour-timebank.test'],
                    'category_id'   => $categoryIds['community'] ?? null,
                    'description'   => $description,
                    'location'      => $location,
                    'start_time'    => $start,
                    'start_date'    => $start,
                    'end_time'      => $start->copy()->addHours($duration),
                    'max_attendees' => 50,
                    'is_online'     => 0,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ],
            );
        }
    }
}
