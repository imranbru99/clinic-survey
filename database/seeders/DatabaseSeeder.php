<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicSurveyRecord;
use App\Models\ClinicSurveyParty;
use App\Models\ClinicSurveyCash;
use App\Models\ClinicSurveyCrew;
use App\Models\ClinicSurveySupply;
use App\Models\ClinicSurveyDiary;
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
                'name' => 'Pioneerandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000320',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-survey.test'],
            [
                'name' => 'Hana Pham Pioneerandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000003201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-survey.test'],
            [
                'name' => 'Kenji Tan Pioneerandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000003202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerandco',
            'legal_name' => 'Pioneerandco Clinic Survey',
            'tagline' => 'Clinic Survey in Manila',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '420 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000320',
            'company_email' => 'hello@clinic-survey.test',
            'whatsapp' => '6300000320',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'PION-0320',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicSurveyRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Survey record 1 · Hana Pham Pioneerandco · Pioneerandco'],
            [
                'chart_no' => 'Clinic Survey record 1 · Hana Pham Pioneerandco · Pioneerandco',
                'clinician_name' => 'Hana Pham Pioneerandco',
                'fee_amount' => 1320.00,
                'due_on' => '2026-12-24',
                'priority_band' => 'low',
                'balance_due' => 1320.00
            ]
        );
        ClinicSurveyRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Survey record 2 · Kenji Tan Pioneerandco · Pioneerandco'],
            [
                'chart_no' => 'Clinic Survey record 2 · Kenji Tan Pioneerandco · Pioneerandco',
                'clinician_name' => 'Kenji Tan Pioneerandco',
                'fee_amount' => 1344.00,
                'due_on' => '2026-12-25',
                'priority_band' => 'normal',
                'balance_due' => 1344.00
            ]
        );
        ClinicSurveyRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Survey record 3 · Mei Pham Pioneerandco · Pioneerandco'],
            [
                'chart_no' => 'Clinic Survey record 3 · Mei Pham Pioneerandco · Pioneerandco',
                'clinician_name' => 'Mei Pham Pioneerandco',
                'fee_amount' => 1368.00,
                'due_on' => '2026-12-26',
                'priority_band' => 'high',
                'balance_due' => 1368.00
            ]
        );
        ClinicSurveyRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Survey record 4 · Sora Tan Pioneerandco · Pioneerandco'],
            [
                'chart_no' => 'Clinic Survey record 4 · Sora Tan Pioneerandco · Pioneerandco',
                'clinician_name' => 'Sora Tan Pioneerandco',
                'fee_amount' => 1392.00,
                'due_on' => '2026-12-27',
                'priority_band' => 'urgent',
                'balance_due' => 1392.00
            ]
        );
        ClinicSurveyParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Survey party 1 · Minh Pham Pioneerandco · Pioneerandco'],
            [
                'patient_name' => 'Clinic Survey party 1 · Minh Pham Pioneerandco · Pioneerandco',
                'chart_no' => 'Manila Chart 1',
                'visit_count' => 52,
                'next_visit' => '2026-12-24',
                'open_balance' => 1331.00,
                'due_on' => '2026-12-24'
            ]
        );
        ClinicSurveyParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Survey party 2 · Aya Tan Pioneerandco · Pioneerandco'],
            [
                'patient_name' => 'Clinic Survey party 2 · Aya Tan Pioneerandco · Pioneerandco',
                'chart_no' => 'Manila Chart 2',
                'visit_count' => 57,
                'next_visit' => '2026-12-25',
                'open_balance' => 1355.00,
                'due_on' => '2026-12-25'
            ]
        );
        ClinicSurveyParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Survey party 3 · Wei Pham Pioneerandco · Pioneerandco'],
            [
                'patient_name' => 'Clinic Survey party 3 · Wei Pham Pioneerandco · Pioneerandco',
                'chart_no' => 'Manila Chart 3',
                'visit_count' => 62,
                'next_visit' => '2026-12-26',
                'open_balance' => 1379.00,
                'due_on' => '2026-12-26'
            ]
        );
        ClinicSurveyParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Survey party 4 · Haruto Tan Pioneerandco · Pioneerandco'],
            [
                'patient_name' => 'Clinic Survey party 4 · Haruto Tan Pioneerandco · Pioneerandco',
                'chart_no' => 'Manila Chart 4',
                'visit_count' => 67,
                'next_visit' => '2026-12-27',
                'open_balance' => 1403.00,
                'due_on' => '2026-12-27'
            ]
        );
        ClinicSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Survey cash 1 · Linh Pham Pioneerandco · Pioneerandco'],
            [
                'reference_code' => 'Clinic Survey cash 1 · Linh Pham Pioneerandco · Pioneerandco',
                'currency_code' => 'Manila Currency 1',
                'issued_on' => '2026-12-24',
                'net_amount' => 1342.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        ClinicSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Survey cash 2 · Jiwoo Tan Pioneerandco · Pioneerandco'],
            [
                'reference_code' => 'Clinic Survey cash 2 · Jiwoo Tan Pioneerandco · Pioneerandco',
                'currency_code' => 'Manila Currency 2',
                'issued_on' => '2026-12-25',
                'net_amount' => 1366.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        ClinicSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Survey cash 3 · An Pham Pioneerandco · Pioneerandco'],
            [
                'reference_code' => 'Clinic Survey cash 3 · An Pham Pioneerandco · Pioneerandco',
                'currency_code' => 'Manila Currency 3',
                'issued_on' => '2026-12-26',
                'net_amount' => 1390.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        ClinicSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Survey cash 4 · Riku Tan Pioneerandco · Pioneerandco'],
            [
                'reference_code' => 'Clinic Survey cash 4 · Riku Tan Pioneerandco · Pioneerandco',
                'currency_code' => 'Manila Currency 4',
                'issued_on' => '2026-12-27',
                'net_amount' => 1414.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        ClinicSurveyCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Survey crew 1 · Hana Pham Pioneerandco · Pioneerandco'],
            [
                'phone_no' => 'Clinic Survey crew 1 · Hana Pham Pioneerandco · Pioneerandco',
                'review_on' => '2026-12-24',
                'overtime_ok' => true,
                'badge_code' => 'Manila Badge 1',
                'emergency_name' => 'Hana Pham Pioneerandco',
                'shift_name' => 'open'
            ]
        );
        ClinicSurveyCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Survey crew 2 · Kenji Tan Pioneerandco · Pioneerandco'],
            [
                'phone_no' => 'Clinic Survey crew 2 · Kenji Tan Pioneerandco · Pioneerandco',
                'review_on' => '2026-12-25',
                'overtime_ok' => false,
                'badge_code' => 'Manila Badge 2',
                'emergency_name' => 'Kenji Tan Pioneerandco',
                'shift_name' => 'mid'
            ]
        );
        ClinicSurveyCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Survey crew 3 · Mei Pham Pioneerandco · Pioneerandco'],
            [
                'phone_no' => 'Clinic Survey crew 3 · Mei Pham Pioneerandco · Pioneerandco',
                'review_on' => '2026-12-26',
                'overtime_ok' => true,
                'badge_code' => 'Manila Badge 3',
                'emergency_name' => 'Mei Pham Pioneerandco',
                'shift_name' => 'close'
            ]
        );
        ClinicSurveyCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Survey crew 4 · Sora Tan Pioneerandco · Pioneerandco'],
            [
                'phone_no' => 'Clinic Survey crew 4 · Sora Tan Pioneerandco · Pioneerandco',
                'review_on' => '2026-12-27',
                'overtime_ok' => false,
                'badge_code' => 'Manila Badge 4',
                'emergency_name' => 'Sora Tan Pioneerandco',
                'shift_name' => 'night'
            ]
        );
        ClinicSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Survey supply 1 · Minh Pham Pioneerandco · Pioneerandco'],
            [
                'sku_code' => 'Clinic Survey supply 1 · Minh Pham Pioneerandco · Pioneerandco',
                'lead_days' => 52,
                'preferred' => true,
                'min_order' => 52,
                'supply_note' => 'Clinic Survey supply 1 · Minh Pham Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1364.00 PHP. It belongs on the Suppliers · Clinic Survey book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 1'
            ]
        );
        ClinicSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Survey supply 2 · Aya Tan Pioneerandco · Pioneerandco'],
            [
                'sku_code' => 'Clinic Survey supply 2 · Aya Tan Pioneerandco · Pioneerandco',
                'lead_days' => 57,
                'preferred' => false,
                'min_order' => 57,
                'supply_note' => 'Clinic Survey supply 2 · Aya Tan Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1388.00 PHP. It belongs on the Suppliers · Clinic Survey book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 2'
            ]
        );
        ClinicSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Survey supply 3 · Wei Pham Pioneerandco · Pioneerandco'],
            [
                'sku_code' => 'Clinic Survey supply 3 · Wei Pham Pioneerandco · Pioneerandco',
                'lead_days' => 62,
                'preferred' => true,
                'min_order' => 62,
                'supply_note' => 'Clinic Survey supply 3 · Wei Pham Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1412.00 PHP. It belongs on the Suppliers · Clinic Survey book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 3'
            ]
        );
        ClinicSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Survey supply 4 · Haruto Tan Pioneerandco · Pioneerandco'],
            [
                'sku_code' => 'Clinic Survey supply 4 · Haruto Tan Pioneerandco · Pioneerandco',
                'lead_days' => 67,
                'preferred' => false,
                'min_order' => 67,
                'supply_note' => 'Clinic Survey supply 4 · Haruto Tan Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1436.00 PHP. It belongs on the Suppliers · Clinic Survey book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 4'
            ]
        );
        ClinicSurveyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Survey diary 1 · Linh Pham Pioneerandco · Pioneerandco'],
            [
                'attachment_ref' => 'Clinic Survey diary 1 · Linh Pham Pioneerandco · Pioneerandco',
                'minutes_spent' => 52,
                'next_step' => 'Manila Next step 1',
                'happened_at' => '2026-12-24 08:15:00',
                'closed_flag' => true,
                'entry_body' => 'Clinic Survey diary 1 · Linh Pham Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1375.00 PHP. It belongs on the Diary · Pioneerandco book and is not reused by another application.'
            ]
        );
        ClinicSurveyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Survey diary 2 · Jiwoo Tan Pioneerandco · Pioneerandco'],
            [
                'attachment_ref' => 'Clinic Survey diary 2 · Jiwoo Tan Pioneerandco · Pioneerandco',
                'minutes_spent' => 57,
                'next_step' => 'Manila Next step 2',
                'happened_at' => '2026-12-25 09:15:00',
                'closed_flag' => false,
                'entry_body' => 'Clinic Survey diary 2 · Jiwoo Tan Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1399.00 PHP. It belongs on the Diary · Pioneerandco book and is not reused by another application.'
            ]
        );
        ClinicSurveyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Survey diary 3 · An Pham Pioneerandco · Pioneerandco'],
            [
                'attachment_ref' => 'Clinic Survey diary 3 · An Pham Pioneerandco · Pioneerandco',
                'minutes_spent' => 62,
                'next_step' => 'Manila Next step 3',
                'happened_at' => '2026-12-26 10:15:00',
                'closed_flag' => true,
                'entry_body' => 'Clinic Survey diary 3 · An Pham Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1423.00 PHP. It belongs on the Diary · Pioneerandco book and is not reused by another application.'
            ]
        );
        ClinicSurveyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Survey diary 4 · Riku Tan Pioneerandco · Pioneerandco'],
            [
                'attachment_ref' => 'Clinic Survey diary 4 · Riku Tan Pioneerandco · Pioneerandco',
                'minutes_spent' => 67,
                'next_step' => 'Manila Next step 4',
                'happened_at' => '2026-12-27 11:15:00',
                'closed_flag' => false,
                'entry_body' => 'Clinic Survey diary 4 · Riku Tan Pioneerandco · Pioneerandco is a healthcare row for Pioneerandco in Manila, Philippines. The amount on this row is 1447.00 PHP. It belongs on the Diary · Pioneerandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-survey-open'],
            [
                'title' => 'How Pioneerandco opens Clinic Survey',
                'excerpt' => 'For healthcare in Manila, Pioneerandco uses Clinic Survey instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Pioneerandco in Manila runs Clinic Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-survey-monday'],
            [
                'title' => 'Clinic Survey Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Survey, then Money · Pioneerandco, then Diary · Pioneerandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
