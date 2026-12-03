<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RawMaterialTrackerRecord;
use App\Models\RawMaterialTrackerParty;
use App\Models\RawMaterialTrackerCash;
use App\Models\RawMaterialTrackerCrew;
use App\Models\RawMaterialTrackerSupply;
use App\Models\RawMaterialTrackerDiary;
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
                'name' => 'Fieldhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000158',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@raw-material-tracker.test'],
            [
                'name' => 'Elena Lind Fieldhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000001581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@raw-material-tracker.test'],
            [
                'name' => 'Jonas Keller Fieldhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000001582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldhouse',
            'legal_name' => 'Fieldhouse Raw Material Tracker',
            'tagline' => 'Raw Material Tracker in Amsterdam',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '258 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000158',
            'company_email' => 'hello@raw-material-tracker.test',
            'whatsapp' => '3100000158',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'FIEL-0158',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RawMaterialTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Raw Material Tracker record 1 · Elena Lind Fieldhouse · Fieldhouse'],
            [
                'work_order_no' => 'Raw Material Tracker record 1 · Elena Lind Fieldhouse · Fieldhouse',
                'batch_code' => 'Amsterdam Batch 1',
                'qty_good' => 70,
                'unit_cost' => 3042.00,
                'priority_band' => 'low',
                'window_start' => '2026-12-24 08:15:00'
            ]
        );
        RawMaterialTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Raw Material Tracker record 2 · Jonas Keller Fieldhouse · Fieldhouse'],
            [
                'work_order_no' => 'Raw Material Tracker record 2 · Jonas Keller Fieldhouse · Fieldhouse',
                'batch_code' => 'Amsterdam Batch 2',
                'qty_good' => 75,
                'unit_cost' => 3066.00,
                'priority_band' => 'normal',
                'window_start' => '2026-12-25 09:15:00'
            ]
        );
        RawMaterialTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Raw Material Tracker record 3 · Ines Lind Fieldhouse · Fieldhouse'],
            [
                'work_order_no' => 'Raw Material Tracker record 3 · Ines Lind Fieldhouse · Fieldhouse',
                'batch_code' => 'Amsterdam Batch 3',
                'qty_good' => 80,
                'unit_cost' => 3090.00,
                'priority_band' => 'high',
                'window_start' => '2026-12-26 10:15:00'
            ]
        );
        RawMaterialTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Raw Material Tracker record 4 · Hugo Keller Fieldhouse · Fieldhouse'],
            [
                'work_order_no' => 'Raw Material Tracker record 4 · Hugo Keller Fieldhouse · Fieldhouse',
                'batch_code' => 'Amsterdam Batch 4',
                'qty_good' => 85,
                'unit_cost' => 3114.00,
                'priority_band' => 'urgent',
                'window_start' => '2026-12-27 11:15:00'
            ]
        );
        RawMaterialTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Raw Material Tracker party 1 · Greta Lind Fieldhouse · Fieldhouse'],
            [
                'account_name' => 'Raw Material Tracker party 1 · Greta Lind Fieldhouse · Fieldhouse',
                'contact_name' => 'Greta Lind Fieldhouse',
                'city_name' => 'Greta Lind Fieldhouse',
                'credit_ok' => true,
                'account_note' => 'Raw Material Tracker party 1 · Greta Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3053.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.',
                'condition_note' => 'Raw Material Tracker party 1 · Greta Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3053.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Raw Material Tracker party 2 · Luca Keller Fieldhouse · Fieldhouse'],
            [
                'account_name' => 'Raw Material Tracker party 2 · Luca Keller Fieldhouse · Fieldhouse',
                'contact_name' => 'Luca Keller Fieldhouse',
                'city_name' => 'Luca Keller Fieldhouse',
                'credit_ok' => false,
                'account_note' => 'Raw Material Tracker party 2 · Luca Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3077.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.',
                'condition_note' => 'Raw Material Tracker party 2 · Luca Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3077.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Raw Material Tracker party 3 · Freya Lind Fieldhouse · Fieldhouse'],
            [
                'account_name' => 'Raw Material Tracker party 3 · Freya Lind Fieldhouse · Fieldhouse',
                'contact_name' => 'Freya Lind Fieldhouse',
                'city_name' => 'Freya Lind Fieldhouse',
                'credit_ok' => true,
                'account_note' => 'Raw Material Tracker party 3 · Freya Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3101.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.',
                'condition_note' => 'Raw Material Tracker party 3 · Freya Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3101.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Raw Material Tracker party 4 · Mateo Keller Fieldhouse · Fieldhouse'],
            [
                'account_name' => 'Raw Material Tracker party 4 · Mateo Keller Fieldhouse · Fieldhouse',
                'contact_name' => 'Mateo Keller Fieldhouse',
                'city_name' => 'Mateo Keller Fieldhouse',
                'credit_ok' => false,
                'account_note' => 'Raw Material Tracker party 4 · Mateo Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3125.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.',
                'condition_note' => 'Raw Material Tracker party 4 · Mateo Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3125.00 EUR. It belongs on the Accounts · Raw Material Tracker book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Raw Material Tracker cash 1 · Clara Lind Fieldhouse · Fieldhouse'],
            [
                'money_title' => 'Raw Material Tracker cash 1 · Clara Lind Fieldhouse · Fieldhouse',
                'method_name' => 'cash',
                'reference_code' => 'Amsterdam Reference 1',
                'late_fee' => 3064.00,
                'approved_flag' => true,
                'money_note' => 'Raw Material Tracker cash 1 · Clara Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3064.00 EUR. It belongs on the Money · Fieldhouse book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Raw Material Tracker cash 2 · Soren Keller Fieldhouse · Fieldhouse'],
            [
                'money_title' => 'Raw Material Tracker cash 2 · Soren Keller Fieldhouse · Fieldhouse',
                'method_name' => 'card',
                'reference_code' => 'Amsterdam Reference 2',
                'late_fee' => 3088.00,
                'approved_flag' => false,
                'money_note' => 'Raw Material Tracker cash 2 · Soren Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3088.00 EUR. It belongs on the Money · Fieldhouse book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Raw Material Tracker cash 3 · Petra Lind Fieldhouse · Fieldhouse'],
            [
                'money_title' => 'Raw Material Tracker cash 3 · Petra Lind Fieldhouse · Fieldhouse',
                'method_name' => 'transfer',
                'reference_code' => 'Amsterdam Reference 3',
                'late_fee' => 3112.00,
                'approved_flag' => true,
                'money_note' => 'Raw Material Tracker cash 3 · Petra Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3112.00 EUR. It belongs on the Money · Fieldhouse book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Raw Material Tracker cash 4 · Nolan Keller Fieldhouse · Fieldhouse'],
            [
                'money_title' => 'Raw Material Tracker cash 4 · Nolan Keller Fieldhouse · Fieldhouse',
                'method_name' => 'credit',
                'reference_code' => 'Amsterdam Reference 4',
                'late_fee' => 3136.00,
                'approved_flag' => false,
                'money_note' => 'Raw Material Tracker cash 4 · Nolan Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3136.00 EUR. It belongs on the Money · Fieldhouse book and is not reused by another application.'
            ]
        );
        RawMaterialTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Raw Material Tracker crew 1 · Elena Lind Fieldhouse · Fieldhouse'],
            [
                'role_title' => 'Raw Material Tracker crew 1 · Elena Lind Fieldhouse · Fieldhouse',
                'shift_name' => 'open',
                'hourly_rate' => 3075.00,
                'hired_on' => '2026-12-24',
                'hours_week' => 70,
                'overtime_ok' => true
            ]
        );
        RawMaterialTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Raw Material Tracker crew 2 · Jonas Keller Fieldhouse · Fieldhouse'],
            [
                'role_title' => 'Raw Material Tracker crew 2 · Jonas Keller Fieldhouse · Fieldhouse',
                'shift_name' => 'mid',
                'hourly_rate' => 3099.00,
                'hired_on' => '2026-12-25',
                'hours_week' => 75,
                'overtime_ok' => false
            ]
        );
        RawMaterialTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Raw Material Tracker crew 3 · Ines Lind Fieldhouse · Fieldhouse'],
            [
                'role_title' => 'Raw Material Tracker crew 3 · Ines Lind Fieldhouse · Fieldhouse',
                'shift_name' => 'close',
                'hourly_rate' => 3123.00,
                'hired_on' => '2026-12-26',
                'hours_week' => 80,
                'overtime_ok' => true
            ]
        );
        RawMaterialTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Raw Material Tracker crew 4 · Hugo Keller Fieldhouse · Fieldhouse'],
            [
                'role_title' => 'Raw Material Tracker crew 4 · Hugo Keller Fieldhouse · Fieldhouse',
                'shift_name' => 'night',
                'hourly_rate' => 3147.00,
                'hired_on' => '2026-12-27',
                'hours_week' => 85,
                'overtime_ok' => false
            ]
        );
        RawMaterialTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Raw Material Tracker supply 1 · Greta Lind Fieldhouse · Fieldhouse'],
            [
                'item_name' => 'Raw Material Tracker supply 1 · Greta Lind Fieldhouse · Fieldhouse',
                'sku_code' => 'Amsterdam Supplier SKU 1',
                'pack_qty' => 70,
                'min_order' => 70,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Lind Fieldhouse'
            ]
        );
        RawMaterialTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Raw Material Tracker supply 2 · Luca Keller Fieldhouse · Fieldhouse'],
            [
                'item_name' => 'Raw Material Tracker supply 2 · Luca Keller Fieldhouse · Fieldhouse',
                'sku_code' => 'Amsterdam Supplier SKU 2',
                'pack_qty' => 75,
                'min_order' => 75,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Keller Fieldhouse'
            ]
        );
        RawMaterialTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Raw Material Tracker supply 3 · Freya Lind Fieldhouse · Fieldhouse'],
            [
                'item_name' => 'Raw Material Tracker supply 3 · Freya Lind Fieldhouse · Fieldhouse',
                'sku_code' => 'Amsterdam Supplier SKU 3',
                'pack_qty' => 80,
                'min_order' => 80,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Lind Fieldhouse'
            ]
        );
        RawMaterialTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Raw Material Tracker supply 4 · Mateo Keller Fieldhouse · Fieldhouse'],
            [
                'item_name' => 'Raw Material Tracker supply 4 · Mateo Keller Fieldhouse · Fieldhouse',
                'sku_code' => 'Amsterdam Supplier SKU 4',
                'pack_qty' => 85,
                'min_order' => 85,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Keller Fieldhouse'
            ]
        );
        RawMaterialTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Raw Material Tracker diary 1 · Clara Lind Fieldhouse · Fieldhouse'],
            [
                'location_name' => 'Raw Material Tracker diary 1 · Clara Lind Fieldhouse · Fieldhouse',
                'entry_body' => 'Raw Material Tracker diary 1 · Clara Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3097.00 EUR. It belongs on the Diary · Fieldhouse book and is not reused by another application.',
                'minutes_spent' => 70,
                'next_step' => 'Amsterdam Next step 1',
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 08:15:00'
            ]
        );
        RawMaterialTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Raw Material Tracker diary 2 · Soren Keller Fieldhouse · Fieldhouse'],
            [
                'location_name' => 'Raw Material Tracker diary 2 · Soren Keller Fieldhouse · Fieldhouse',
                'entry_body' => 'Raw Material Tracker diary 2 · Soren Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3121.00 EUR. It belongs on the Diary · Fieldhouse book and is not reused by another application.',
                'minutes_spent' => 75,
                'next_step' => 'Amsterdam Next step 2',
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 09:15:00'
            ]
        );
        RawMaterialTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Raw Material Tracker diary 3 · Petra Lind Fieldhouse · Fieldhouse'],
            [
                'location_name' => 'Raw Material Tracker diary 3 · Petra Lind Fieldhouse · Fieldhouse',
                'entry_body' => 'Raw Material Tracker diary 3 · Petra Lind Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3145.00 EUR. It belongs on the Diary · Fieldhouse book and is not reused by another application.',
                'minutes_spent' => 80,
                'next_step' => 'Amsterdam Next step 3',
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 10:15:00'
            ]
        );
        RawMaterialTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Raw Material Tracker diary 4 · Nolan Keller Fieldhouse · Fieldhouse'],
            [
                'location_name' => 'Raw Material Tracker diary 4 · Nolan Keller Fieldhouse · Fieldhouse',
                'entry_body' => 'Raw Material Tracker diary 4 · Nolan Keller Fieldhouse · Fieldhouse is a manufacturing row for Fieldhouse in Amsterdam, Netherlands. The amount on this row is 3169.00 EUR. It belongs on the Diary · Fieldhouse book and is not reused by another application.',
                'minutes_spent' => 85,
                'next_step' => 'Amsterdam Next step 4',
                'happened_on' => '2026-12-27',
                'happened_at' => '2026-12-27 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'raw-material-tracker-open'],
            [
                'title' => 'How Fieldhouse opens Raw Material Tracker',
                'excerpt' => 'Amsterdam is where Fieldhouse put Raw Material Tracker. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Fieldhouse in Amsterdam runs Raw Material Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'raw-material-tracker-monday'],
            [
                'title' => 'Raw Material Tracker Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Raw Material Tracker, then Money · Fieldhouse, then Diary · Fieldhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
