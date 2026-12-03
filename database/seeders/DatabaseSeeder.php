<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformanceEducationRecord;
use App\Models\StaffPerformanceEducationParty;
use App\Models\StaffPerformanceEducationCash;
use App\Models\StaffPerformanceEducationCrew;
use App\Models\StaffPerformanceEducationSupply;
use App\Models\StaffPerformanceEducationDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Silverroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000372',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-education.test'],
            [
                'name' => 'Amina Hossain Silverroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000003721',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-education.test'],
            [
                'name' => 'Yusuf Sultana Silverroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000003722',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverroom',
            'legal_name' => 'Silverroom Staff Performance Education',
            'tagline' => 'Staff Performance Education in Kathmandu',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '472 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000372',
            'company_email' => 'hello@staff-performance-education.test',
            'whatsapp' => '97700000372',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'SILV-0372',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformanceEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Staff Performance Education record 1 · Amina Hossain Silverroom · Silverroom'],
            [
                'student_code' => 'Staff Performance Education record 1 · Amina Hossain Silverroom · Silverroom',
                'course_name' => 'Amina Hossain Silverroom',
                'session_on' => '2026-12-22',
                'class_note' => 'Staff Performance Education record 1 · Amina Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2308.00 NPR. It belongs on the Staff Performance Education book and is not reused by another application.',
                'reference_code' => 'Kathmandu Reference 1',
                'due_on' => '2026-12-22'
            ]
        );
        StaffPerformanceEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Staff Performance Education record 2 · Yusuf Sultana Silverroom · Silverroom'],
            [
                'student_code' => 'Staff Performance Education record 2 · Yusuf Sultana Silverroom · Silverroom',
                'course_name' => 'Yusuf Sultana Silverroom',
                'session_on' => '2026-12-23',
                'class_note' => 'Staff Performance Education record 2 · Yusuf Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2332.00 NPR. It belongs on the Staff Performance Education book and is not reused by another application.',
                'reference_code' => 'Kathmandu Reference 2',
                'due_on' => '2026-12-23'
            ]
        );
        StaffPerformanceEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Staff Performance Education record 3 · Noor Hossain Silverroom · Silverroom'],
            [
                'student_code' => 'Staff Performance Education record 3 · Noor Hossain Silverroom · Silverroom',
                'course_name' => 'Noor Hossain Silverroom',
                'session_on' => '2026-12-24',
                'class_note' => 'Staff Performance Education record 3 · Noor Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2356.00 NPR. It belongs on the Staff Performance Education book and is not reused by another application.',
                'reference_code' => 'Kathmandu Reference 3',
                'due_on' => '2026-12-24'
            ]
        );
        StaffPerformanceEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Staff Performance Education record 4 · Farid Sultana Silverroom · Silverroom'],
            [
                'student_code' => 'Staff Performance Education record 4 · Farid Sultana Silverroom · Silverroom',
                'course_name' => 'Farid Sultana Silverroom',
                'session_on' => '2026-12-25',
                'class_note' => 'Staff Performance Education record 4 · Farid Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2380.00 NPR. It belongs on the Staff Performance Education book and is not reused by another application.',
                'reference_code' => 'Kathmandu Reference 4',
                'due_on' => '2026-12-25'
            ]
        );
        StaffPerformanceEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Staff Performance Education party 1 · Hana Hossain Silverroom · Silverroom'],
            [
                'learner_name' => 'Staff Performance Education party 1 · Hana Hossain Silverroom · Silverroom',
                'guardian_name' => 'Hana Hossain Silverroom',
                'attendance_pct' => 14,
                'active_student' => true,
                'phone_no' => 'Kathmandu Phone 1',
                'open_balance' => 2319.00
            ]
        );
        StaffPerformanceEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Staff Performance Education party 2 · Imran Sultana Silverroom · Silverroom'],
            [
                'learner_name' => 'Staff Performance Education party 2 · Imran Sultana Silverroom · Silverroom',
                'guardian_name' => 'Imran Sultana Silverroom',
                'attendance_pct' => 19,
                'active_student' => false,
                'phone_no' => 'Kathmandu Phone 2',
                'open_balance' => 2343.00
            ]
        );
        StaffPerformanceEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Staff Performance Education party 3 · Sadia Hossain Silverroom · Silverroom'],
            [
                'learner_name' => 'Staff Performance Education party 3 · Sadia Hossain Silverroom · Silverroom',
                'guardian_name' => 'Sadia Hossain Silverroom',
                'attendance_pct' => 24,
                'active_student' => true,
                'phone_no' => 'Kathmandu Phone 3',
                'open_balance' => 2367.00
            ]
        );
        StaffPerformanceEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Staff Performance Education party 4 · Rahim Sultana Silverroom · Silverroom'],
            [
                'learner_name' => 'Staff Performance Education party 4 · Rahim Sultana Silverroom · Silverroom',
                'guardian_name' => 'Rahim Sultana Silverroom',
                'attendance_pct' => 29,
                'active_student' => false,
                'phone_no' => 'Kathmandu Phone 4',
                'open_balance' => 2391.00
            ]
        );
        StaffPerformanceEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Education cash 1 · Lamia Hossain Silverroom · Silverroom'],
            [
                'currency_code' => 'Staff Performance Education cash 1 · Lamia Hossain Silverroom · Silverroom',
                'late_fee' => 2330.00,
                'approved_flag' => true,
                'due_on' => '2026-12-22',
                'net_amount' => 2330.00,
                'money_state' => 'draft'
            ]
        );
        StaffPerformanceEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Education cash 2 · Kabir Sultana Silverroom · Silverroom'],
            [
                'currency_code' => 'Staff Performance Education cash 2 · Kabir Sultana Silverroom · Silverroom',
                'late_fee' => 2354.00,
                'approved_flag' => false,
                'due_on' => '2026-12-23',
                'net_amount' => 2354.00,
                'money_state' => 'sent'
            ]
        );
        StaffPerformanceEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Education cash 3 · Nusrat Hossain Silverroom · Silverroom'],
            [
                'currency_code' => 'Staff Performance Education cash 3 · Nusrat Hossain Silverroom · Silverroom',
                'late_fee' => 2378.00,
                'approved_flag' => true,
                'due_on' => '2026-12-24',
                'net_amount' => 2378.00,
                'money_state' => 'partial'
            ]
        );
        StaffPerformanceEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Education cash 4 · Tariq Sultana Silverroom · Silverroom'],
            [
                'currency_code' => 'Staff Performance Education cash 4 · Tariq Sultana Silverroom · Silverroom',
                'late_fee' => 2402.00,
                'approved_flag' => false,
                'due_on' => '2026-12-25',
                'net_amount' => 2402.00,
                'money_state' => 'paid'
            ]
        );
        StaffPerformanceEducationCrew::query()->updateOrCreate(
            ['language_name' => 'Staff Performance Education crew 1 · Amina Hossain Silverroom · Silverroom'],
            [
                'language_name' => 'Staff Performance Education crew 1 · Amina Hossain Silverroom · Silverroom',
                'hourly_rate' => 2341.00,
                'hired_on' => '2026-12-22',
                'hours_week' => 14,
                'overtime_ok' => true,
                'crew_note' => 'Staff Performance Education crew 1 · Amina Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2341.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationCrew::query()->updateOrCreate(
            ['language_name' => 'Staff Performance Education crew 2 · Yusuf Sultana Silverroom · Silverroom'],
            [
                'language_name' => 'Staff Performance Education crew 2 · Yusuf Sultana Silverroom · Silverroom',
                'hourly_rate' => 2365.00,
                'hired_on' => '2026-12-23',
                'hours_week' => 19,
                'overtime_ok' => false,
                'crew_note' => 'Staff Performance Education crew 2 · Yusuf Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2365.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationCrew::query()->updateOrCreate(
            ['language_name' => 'Staff Performance Education crew 3 · Noor Hossain Silverroom · Silverroom'],
            [
                'language_name' => 'Staff Performance Education crew 3 · Noor Hossain Silverroom · Silverroom',
                'hourly_rate' => 2389.00,
                'hired_on' => '2026-12-24',
                'hours_week' => 24,
                'overtime_ok' => true,
                'crew_note' => 'Staff Performance Education crew 3 · Noor Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2389.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationCrew::query()->updateOrCreate(
            ['language_name' => 'Staff Performance Education crew 4 · Farid Sultana Silverroom · Silverroom'],
            [
                'language_name' => 'Staff Performance Education crew 4 · Farid Sultana Silverroom · Silverroom',
                'hourly_rate' => 2413.00,
                'hired_on' => '2026-12-25',
                'hours_week' => 29,
                'overtime_ok' => false,
                'crew_note' => 'Staff Performance Education crew 4 · Farid Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2413.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Education supply 1 · Hana Hossain Silverroom · Silverroom'],
            [
                'warehouse_name' => 'Staff Performance Education supply 1 · Hana Hossain Silverroom · Silverroom',
                'supply_note' => 'Staff Performance Education supply 1 · Hana Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2352.00 NPR. It belongs on the Suppliers · Staff Performance Education book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 1',
                'currency_code' => 'Kathmandu Currency 1',
                'pack_qty' => 14,
                'lead_days' => 14
            ]
        );
        StaffPerformanceEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Education supply 2 · Imran Sultana Silverroom · Silverroom'],
            [
                'warehouse_name' => 'Staff Performance Education supply 2 · Imran Sultana Silverroom · Silverroom',
                'supply_note' => 'Staff Performance Education supply 2 · Imran Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2376.00 NPR. It belongs on the Suppliers · Staff Performance Education book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 2',
                'currency_code' => 'Kathmandu Currency 2',
                'pack_qty' => 19,
                'lead_days' => 19
            ]
        );
        StaffPerformanceEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Education supply 3 · Sadia Hossain Silverroom · Silverroom'],
            [
                'warehouse_name' => 'Staff Performance Education supply 3 · Sadia Hossain Silverroom · Silverroom',
                'supply_note' => 'Staff Performance Education supply 3 · Sadia Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2400.00 NPR. It belongs on the Suppliers · Staff Performance Education book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 3',
                'currency_code' => 'Kathmandu Currency 3',
                'pack_qty' => 24,
                'lead_days' => 24
            ]
        );
        StaffPerformanceEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Education supply 4 · Rahim Sultana Silverroom · Silverroom'],
            [
                'warehouse_name' => 'Staff Performance Education supply 4 · Rahim Sultana Silverroom · Silverroom',
                'supply_note' => 'Staff Performance Education supply 4 · Rahim Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2424.00 NPR. It belongs on the Suppliers · Staff Performance Education book and is not reused by another application.',
                'tax_number' => 'Kathmandu Tax number 4',
                'currency_code' => 'Kathmandu Currency 4',
                'pack_qty' => 29,
                'lead_days' => 29
            ]
        );
        StaffPerformanceEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Education diary 1 · Lamia Hossain Silverroom · Silverroom'],
            [
                'owner_name' => 'Staff Performance Education diary 1 · Lamia Hossain Silverroom · Silverroom',
                'entry_body' => 'Staff Performance Education diary 1 · Lamia Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2363.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Lamia Hossain Silverroom',
                'attachment_ref' => 'Kathmandu File reference 1',
                'diary_note' => 'Staff Performance Education diary 1 · Lamia Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2363.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Education diary 2 · Kabir Sultana Silverroom · Silverroom'],
            [
                'owner_name' => 'Staff Performance Education diary 2 · Kabir Sultana Silverroom · Silverroom',
                'entry_body' => 'Staff Performance Education diary 2 · Kabir Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2387.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Kabir Sultana Silverroom',
                'attachment_ref' => 'Kathmandu File reference 2',
                'diary_note' => 'Staff Performance Education diary 2 · Kabir Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2387.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Education diary 3 · Nusrat Hossain Silverroom · Silverroom'],
            [
                'owner_name' => 'Staff Performance Education diary 3 · Nusrat Hossain Silverroom · Silverroom',
                'entry_body' => 'Staff Performance Education diary 3 · Nusrat Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2411.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Nusrat Hossain Silverroom',
                'attachment_ref' => 'Kathmandu File reference 3',
                'diary_note' => 'Staff Performance Education diary 3 · Nusrat Hossain Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2411.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.'
            ]
        );
        StaffPerformanceEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Education diary 4 · Tariq Sultana Silverroom · Silverroom'],
            [
                'owner_name' => 'Staff Performance Education diary 4 · Tariq Sultana Silverroom · Silverroom',
                'entry_body' => 'Staff Performance Education diary 4 · Tariq Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2435.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Tariq Sultana Silverroom',
                'attachment_ref' => 'Kathmandu File reference 4',
                'diary_note' => 'Staff Performance Education diary 4 · Tariq Sultana Silverroom · Silverroom is a education row for Silverroom in Kathmandu, Nepal. The amount on this row is 2435.00 NPR. It belongs on the Diary · Silverroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-education-open'],
            [
                'title' => 'How Silverroom opens Staff Performance Education',
                'excerpt' => 'Staff Performance Education at Silverroom is how a Kathmandu campus opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Silverroom in Kathmandu runs Staff Performance Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-education-monday'],
            [
                'title' => 'Staff Performance Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Staff Performance Education, then Money · Silverroom, then Diary · Silverroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
