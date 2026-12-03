<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmBudgetRecord;
use App\Models\FarmBudgetParty;
use App\Models\FarmBudgetCash;
use App\Models\FarmBudgetCrew;
use App\Models\FarmBudgetSupply;
use App\Models\FarmBudgetDiary;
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
                'name' => 'Riverpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000511',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-budget.test'],
            [
                'name' => 'Amina Rahman Riverpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000005111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-budget.test'],
            [
                'name' => 'Yusuf Khan Riverpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000005112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverpost',
            'legal_name' => 'Riverpost Farm Budget',
            'tagline' => 'Farm Budget in Colombo',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '611 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000511',
            'company_email' => 'hello@farm-budget.test',
            'whatsapp' => '9400000511',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'RIVE-0511',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Farm Budget record 1 · Amina Rahman Riverpost · Riverpost'],
            [
                'budget_name' => 'Farm Budget record 1 · Amina Rahman Riverpost · Riverpost',
                'period_label' => 'Colombo Period 1',
                'actual_amt' => 149.00,
                'opened_on' => '2026-12-26',
                'channel_name' => 'Amina Rahman Riverpost',
                'location_name' => 'Amina Rahman Riverpost'
            ]
        );
        FarmBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Farm Budget record 2 · Yusuf Khan Riverpost · Riverpost'],
            [
                'budget_name' => 'Farm Budget record 2 · Yusuf Khan Riverpost · Riverpost',
                'period_label' => 'Colombo Period 2',
                'actual_amt' => 173.00,
                'opened_on' => '2026-12-27',
                'channel_name' => 'Yusuf Khan Riverpost',
                'location_name' => 'Yusuf Khan Riverpost'
            ]
        );
        FarmBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Farm Budget record 3 · Noor Rahman Riverpost · Riverpost'],
            [
                'budget_name' => 'Farm Budget record 3 · Noor Rahman Riverpost · Riverpost',
                'period_label' => 'Colombo Period 3',
                'actual_amt' => 197.00,
                'opened_on' => '2026-12-01',
                'channel_name' => 'Noor Rahman Riverpost',
                'location_name' => 'Noor Rahman Riverpost'
            ]
        );
        FarmBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Farm Budget record 4 · Farid Khan Riverpost · Riverpost'],
            [
                'budget_name' => 'Farm Budget record 4 · Farid Khan Riverpost · Riverpost',
                'period_label' => 'Colombo Period 4',
                'actual_amt' => 221.00,
                'opened_on' => '2026-12-02',
                'channel_name' => 'Farid Khan Riverpost',
                'location_name' => 'Farid Khan Riverpost'
            ]
        );
        FarmBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Farm Budget party 1 · Hana Rahman Riverpost · Riverpost'],
            [
                'account_name' => 'Farm Budget party 1 · Hana Rahman Riverpost · Riverpost',
                'contact_name' => 'Hana Rahman Riverpost',
                'credit_ok' => true,
                'handler_name' => 'Hana Rahman Riverpost',
                'window_start' => '2026-12-26 08:15:00',
                'tax_amount' => 160.00
            ]
        );
        FarmBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Farm Budget party 2 · Imran Khan Riverpost · Riverpost'],
            [
                'account_name' => 'Farm Budget party 2 · Imran Khan Riverpost · Riverpost',
                'contact_name' => 'Imran Khan Riverpost',
                'credit_ok' => false,
                'handler_name' => 'Imran Khan Riverpost',
                'window_start' => '2026-12-27 09:15:00',
                'tax_amount' => 184.00
            ]
        );
        FarmBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Farm Budget party 3 · Sadia Rahman Riverpost · Riverpost'],
            [
                'account_name' => 'Farm Budget party 3 · Sadia Rahman Riverpost · Riverpost',
                'contact_name' => 'Sadia Rahman Riverpost',
                'credit_ok' => true,
                'handler_name' => 'Sadia Rahman Riverpost',
                'window_start' => '2026-12-01 10:15:00',
                'tax_amount' => 208.00
            ]
        );
        FarmBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Farm Budget party 4 · Rahim Khan Riverpost · Riverpost'],
            [
                'account_name' => 'Farm Budget party 4 · Rahim Khan Riverpost · Riverpost',
                'contact_name' => 'Rahim Khan Riverpost',
                'credit_ok' => false,
                'handler_name' => 'Rahim Khan Riverpost',
                'window_start' => '2026-12-02 11:15:00',
                'tax_amount' => 232.00
            ]
        );
        FarmBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Farm Budget cash 1 · Lamia Rahman Riverpost · Riverpost'],
            [
                'money_title' => 'Farm Budget cash 1 · Lamia Rahman Riverpost · Riverpost',
                'payer_name' => 'Lamia Rahman Riverpost',
                'method_name' => 'cash',
                'receipt_sent' => true,
                'late_fee' => 171.00,
                'approved_flag' => true
            ]
        );
        FarmBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Farm Budget cash 2 · Kabir Khan Riverpost · Riverpost'],
            [
                'money_title' => 'Farm Budget cash 2 · Kabir Khan Riverpost · Riverpost',
                'payer_name' => 'Kabir Khan Riverpost',
                'method_name' => 'card',
                'receipt_sent' => false,
                'late_fee' => 195.00,
                'approved_flag' => false
            ]
        );
        FarmBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Farm Budget cash 3 · Nusrat Rahman Riverpost · Riverpost'],
            [
                'money_title' => 'Farm Budget cash 3 · Nusrat Rahman Riverpost · Riverpost',
                'payer_name' => 'Nusrat Rahman Riverpost',
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'late_fee' => 219.00,
                'approved_flag' => true
            ]
        );
        FarmBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Farm Budget cash 4 · Tariq Khan Riverpost · Riverpost'],
            [
                'money_title' => 'Farm Budget cash 4 · Tariq Khan Riverpost · Riverpost',
                'payer_name' => 'Tariq Khan Riverpost',
                'method_name' => 'credit',
                'receipt_sent' => false,
                'late_fee' => 243.00,
                'approved_flag' => false
            ]
        );
        FarmBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Budget crew 1 · Amina Rahman Riverpost · Riverpost'],
            [
                'crew_name' => 'Farm Budget crew 1 · Amina Rahman Riverpost · Riverpost',
                'shift_name' => 'open',
                'hourly_rate' => 182.00,
                'phone_no' => 'Colombo Phone 1',
                'emergency_name' => 'Amina Rahman Riverpost',
                'language_name' => 'Amina Rahman Riverpost'
            ]
        );
        FarmBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Budget crew 2 · Yusuf Khan Riverpost · Riverpost'],
            [
                'crew_name' => 'Farm Budget crew 2 · Yusuf Khan Riverpost · Riverpost',
                'shift_name' => 'mid',
                'hourly_rate' => 206.00,
                'phone_no' => 'Colombo Phone 2',
                'emergency_name' => 'Yusuf Khan Riverpost',
                'language_name' => 'Yusuf Khan Riverpost'
            ]
        );
        FarmBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Budget crew 3 · Noor Rahman Riverpost · Riverpost'],
            [
                'crew_name' => 'Farm Budget crew 3 · Noor Rahman Riverpost · Riverpost',
                'shift_name' => 'close',
                'hourly_rate' => 230.00,
                'phone_no' => 'Colombo Phone 3',
                'emergency_name' => 'Noor Rahman Riverpost',
                'language_name' => 'Noor Rahman Riverpost'
            ]
        );
        FarmBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Budget crew 4 · Farid Khan Riverpost · Riverpost'],
            [
                'crew_name' => 'Farm Budget crew 4 · Farid Khan Riverpost · Riverpost',
                'shift_name' => 'night',
                'hourly_rate' => 254.00,
                'phone_no' => 'Colombo Phone 4',
                'emergency_name' => 'Farid Khan Riverpost',
                'language_name' => 'Farid Khan Riverpost'
            ]
        );
        FarmBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Budget supply 1 · Hana Rahman Riverpost · Riverpost'],
            [
                'supplier_name' => 'Farm Budget supply 1 · Hana Rahman Riverpost · Riverpost',
                'sku_code' => 'Colombo Supplier SKU 1',
                'pack_qty' => 63,
                'min_order' => 63,
                'contract_until' => '2026-12-26',
                'quality_ok' => true
            ]
        );
        FarmBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Budget supply 2 · Imran Khan Riverpost · Riverpost'],
            [
                'supplier_name' => 'Farm Budget supply 2 · Imran Khan Riverpost · Riverpost',
                'sku_code' => 'Colombo Supplier SKU 2',
                'pack_qty' => 68,
                'min_order' => 68,
                'contract_until' => '2026-12-27',
                'quality_ok' => false
            ]
        );
        FarmBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Budget supply 3 · Sadia Rahman Riverpost · Riverpost'],
            [
                'supplier_name' => 'Farm Budget supply 3 · Sadia Rahman Riverpost · Riverpost',
                'sku_code' => 'Colombo Supplier SKU 3',
                'pack_qty' => 73,
                'min_order' => 73,
                'contract_until' => '2026-12-01',
                'quality_ok' => true
            ]
        );
        FarmBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Budget supply 4 · Rahim Khan Riverpost · Riverpost'],
            [
                'supplier_name' => 'Farm Budget supply 4 · Rahim Khan Riverpost · Riverpost',
                'sku_code' => 'Colombo Supplier SKU 4',
                'pack_qty' => 78,
                'min_order' => 78,
                'contract_until' => '2026-12-02',
                'quality_ok' => false
            ]
        );
        FarmBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Budget diary 1 · Lamia Rahman Riverpost · Riverpost'],
            [
                'entry_title' => 'Farm Budget diary 1 · Lamia Rahman Riverpost · Riverpost',
                'happened_at' => '2026-12-26 08:15:00',
                'location_name' => 'Lamia Rahman Riverpost',
                'entry_body' => 'Farm Budget diary 1 · Lamia Rahman Riverpost · Riverpost is a agriculture row for Riverpost in Colombo, Sri Lanka. The amount on this row is 204.00 LKR. It belongs on the Diary · Riverpost book and is not reused by another application.',
                'attachment_ref' => 'Colombo File reference 1',
                'public_flag' => true
            ]
        );
        FarmBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Budget diary 2 · Kabir Khan Riverpost · Riverpost'],
            [
                'entry_title' => 'Farm Budget diary 2 · Kabir Khan Riverpost · Riverpost',
                'happened_at' => '2026-12-27 09:15:00',
                'location_name' => 'Kabir Khan Riverpost',
                'entry_body' => 'Farm Budget diary 2 · Kabir Khan Riverpost · Riverpost is a agriculture row for Riverpost in Colombo, Sri Lanka. The amount on this row is 228.00 LKR. It belongs on the Diary · Riverpost book and is not reused by another application.',
                'attachment_ref' => 'Colombo File reference 2',
                'public_flag' => false
            ]
        );
        FarmBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Budget diary 3 · Nusrat Rahman Riverpost · Riverpost'],
            [
                'entry_title' => 'Farm Budget diary 3 · Nusrat Rahman Riverpost · Riverpost',
                'happened_at' => '2026-12-01 10:15:00',
                'location_name' => 'Nusrat Rahman Riverpost',
                'entry_body' => 'Farm Budget diary 3 · Nusrat Rahman Riverpost · Riverpost is a agriculture row for Riverpost in Colombo, Sri Lanka. The amount on this row is 252.00 LKR. It belongs on the Diary · Riverpost book and is not reused by another application.',
                'attachment_ref' => 'Colombo File reference 3',
                'public_flag' => true
            ]
        );
        FarmBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Budget diary 4 · Tariq Khan Riverpost · Riverpost'],
            [
                'entry_title' => 'Farm Budget diary 4 · Tariq Khan Riverpost · Riverpost',
                'happened_at' => '2026-12-02 11:15:00',
                'location_name' => 'Tariq Khan Riverpost',
                'entry_body' => 'Farm Budget diary 4 · Tariq Khan Riverpost · Riverpost is a agriculture row for Riverpost in Colombo, Sri Lanka. The amount on this row is 276.00 LKR. It belongs on the Diary · Riverpost book and is not reused by another application.',
                'attachment_ref' => 'Colombo File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-budget-open'],
            [
                'title' => 'How Riverpost opens Farm Budget',
                'excerpt' => 'Riverpost\'s Farm Budget is the agriculture record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Riverpost in Colombo runs Farm Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-budget-monday'],
            [
                'title' => 'Farm Budget Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Budget, then Money · Riverpost, then Diary · Riverpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
