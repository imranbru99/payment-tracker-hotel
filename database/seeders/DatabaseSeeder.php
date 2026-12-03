<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaymentTrackerHotelRecord;
use App\Models\PaymentTrackerHotelParty;
use App\Models\PaymentTrackerHotelCash;
use App\Models\PaymentTrackerHotelCrew;
use App\Models\PaymentTrackerHotelSupply;
use App\Models\PaymentTrackerHotelDiary;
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
                'name' => 'Summitmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000560',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payment-tracker-hotel.test'],
            [
                'name' => 'Mateo Cunha Summitmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000005601',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payment-tracker-hotel.test'],
            [
                'name' => 'Sofia Duarte Summitmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000005602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitmill',
            'legal_name' => 'Summitmill Payment Tracker Hotel',
            'tagline' => 'Payment Tracker Hotel in Mexico City',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '660 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000560',
            'company_email' => 'hello@payment-tracker-hotel.test',
            'whatsapp' => '5200000560',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'SUMM-0560',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PaymentTrackerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Payment Tracker Hotel record 1 · Mateo Cunha Summitmill · Summitmill'],
            [
                'folio_no' => 'Payment Tracker Hotel record 1 · Mateo Cunha Summitmill · Summitmill',
                'room_code' => 'Mexico City Room 1',
                'checked_in' => true,
                'opened_on' => '2026-12-21',
                'handler_name' => 'Mateo Cunha Summitmill',
                'balance_due' => 1080.00
            ]
        );
        PaymentTrackerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Payment Tracker Hotel record 2 · Sofia Duarte Summitmill · Summitmill'],
            [
                'folio_no' => 'Payment Tracker Hotel record 2 · Sofia Duarte Summitmill · Summitmill',
                'room_code' => 'Mexico City Room 2',
                'checked_in' => false,
                'opened_on' => '2026-12-22',
                'handler_name' => 'Sofia Duarte Summitmill',
                'balance_due' => 1104.00
            ]
        );
        PaymentTrackerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Payment Tracker Hotel record 3 · Camila Cunha Summitmill · Summitmill'],
            [
                'folio_no' => 'Payment Tracker Hotel record 3 · Camila Cunha Summitmill · Summitmill',
                'room_code' => 'Mexico City Room 3',
                'checked_in' => true,
                'opened_on' => '2026-12-23',
                'handler_name' => 'Camila Cunha Summitmill',
                'balance_due' => 1128.00
            ]
        );
        PaymentTrackerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Payment Tracker Hotel record 4 · Andre Duarte Summitmill · Summitmill'],
            [
                'folio_no' => 'Payment Tracker Hotel record 4 · Andre Duarte Summitmill · Summitmill',
                'room_code' => 'Mexico City Room 4',
                'checked_in' => false,
                'opened_on' => '2026-12-24',
                'handler_name' => 'Andre Duarte Summitmill',
                'balance_due' => 1152.00
            ]
        );
        PaymentTrackerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Hotel party 1 · Lucia Cunha Summitmill · Summitmill'],
            [
                'guest_name' => 'Payment Tracker Hotel party 1 · Lucia Cunha Summitmill · Summitmill',
                'folio_no' => 'Mexico City Folio 1',
                'nights' => 22,
                'opened_on' => '2026-12-21',
                'channel_name' => 'Lucia Cunha Summitmill',
                'handler_name' => 'Lucia Cunha Summitmill'
            ]
        );
        PaymentTrackerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Hotel party 2 · Diego Duarte Summitmill · Summitmill'],
            [
                'guest_name' => 'Payment Tracker Hotel party 2 · Diego Duarte Summitmill · Summitmill',
                'folio_no' => 'Mexico City Folio 2',
                'nights' => 27,
                'opened_on' => '2026-12-22',
                'channel_name' => 'Diego Duarte Summitmill',
                'handler_name' => 'Diego Duarte Summitmill'
            ]
        );
        PaymentTrackerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Hotel party 3 · Valentina Cunha Summitmill · Summitmill'],
            [
                'guest_name' => 'Payment Tracker Hotel party 3 · Valentina Cunha Summitmill · Summitmill',
                'folio_no' => 'Mexico City Folio 3',
                'nights' => 32,
                'opened_on' => '2026-12-23',
                'channel_name' => 'Valentina Cunha Summitmill',
                'handler_name' => 'Valentina Cunha Summitmill'
            ]
        );
        PaymentTrackerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Hotel party 4 · Noah Duarte Summitmill · Summitmill'],
            [
                'guest_name' => 'Payment Tracker Hotel party 4 · Noah Duarte Summitmill · Summitmill',
                'folio_no' => 'Mexico City Folio 4',
                'nights' => 37,
                'opened_on' => '2026-12-24',
                'channel_name' => 'Noah Duarte Summitmill',
                'handler_name' => 'Noah Duarte Summitmill'
            ]
        );
        PaymentTrackerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Hotel cash 1 · Isabella Cunha Summitmill · Summitmill'],
            [
                'money_title' => 'Payment Tracker Hotel cash 1 · Isabella Cunha Summitmill · Summitmill',
                'due_on' => '2026-12-21',
                'net_amount' => 1102.00,
                'tax_amount' => 1102.00,
                'currency_code' => 'Mexico City Currency 1',
                'money_note' => 'Payment Tracker Hotel cash 1 · Isabella Cunha Summitmill · Summitmill is a hospitality row for Summitmill in Mexico City, Mexico. The amount on this row is 1102.00 MXN. It belongs on the Money · Summitmill book and is not reused by another application.'
            ]
        );
        PaymentTrackerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Hotel cash 2 · Leo Duarte Summitmill · Summitmill'],
            [
                'money_title' => 'Payment Tracker Hotel cash 2 · Leo Duarte Summitmill · Summitmill',
                'due_on' => '2026-12-22',
                'net_amount' => 1126.00,
                'tax_amount' => 1126.00,
                'currency_code' => 'Mexico City Currency 2',
                'money_note' => 'Payment Tracker Hotel cash 2 · Leo Duarte Summitmill · Summitmill is a hospitality row for Summitmill in Mexico City, Mexico. The amount on this row is 1126.00 MXN. It belongs on the Money · Summitmill book and is not reused by another application.'
            ]
        );
        PaymentTrackerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Hotel cash 3 · Maya Cunha Summitmill · Summitmill'],
            [
                'money_title' => 'Payment Tracker Hotel cash 3 · Maya Cunha Summitmill · Summitmill',
                'due_on' => '2026-12-23',
                'net_amount' => 1150.00,
                'tax_amount' => 1150.00,
                'currency_code' => 'Mexico City Currency 3',
                'money_note' => 'Payment Tracker Hotel cash 3 · Maya Cunha Summitmill · Summitmill is a hospitality row for Summitmill in Mexico City, Mexico. The amount on this row is 1150.00 MXN. It belongs on the Money · Summitmill book and is not reused by another application.'
            ]
        );
        PaymentTrackerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Hotel cash 4 · Owen Duarte Summitmill · Summitmill'],
            [
                'money_title' => 'Payment Tracker Hotel cash 4 · Owen Duarte Summitmill · Summitmill',
                'due_on' => '2026-12-24',
                'net_amount' => 1174.00,
                'tax_amount' => 1174.00,
                'currency_code' => 'Mexico City Currency 4',
                'money_note' => 'Payment Tracker Hotel cash 4 · Owen Duarte Summitmill · Summitmill is a hospitality row for Summitmill in Mexico City, Mexico. The amount on this row is 1174.00 MXN. It belongs on the Money · Summitmill book and is not reused by another application.'
            ]
        );
        PaymentTrackerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Hotel crew 1 · Mateo Cunha Summitmill · Summitmill'],
            [
                'crew_name' => 'Payment Tracker Hotel crew 1 · Mateo Cunha Summitmill · Summitmill',
                'hourly_rate' => 1113.00,
                'hired_on' => '2026-12-21',
                'hours_week' => 22,
                'active_crew' => true,
                'language_name' => 'Mateo Cunha Summitmill'
            ]
        );
        PaymentTrackerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Hotel crew 2 · Sofia Duarte Summitmill · Summitmill'],
            [
                'crew_name' => 'Payment Tracker Hotel crew 2 · Sofia Duarte Summitmill · Summitmill',
                'hourly_rate' => 1137.00,
                'hired_on' => '2026-12-22',
                'hours_week' => 27,
                'active_crew' => false,
                'language_name' => 'Sofia Duarte Summitmill'
            ]
        );
        PaymentTrackerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Hotel crew 3 · Camila Cunha Summitmill · Summitmill'],
            [
                'crew_name' => 'Payment Tracker Hotel crew 3 · Camila Cunha Summitmill · Summitmill',
                'hourly_rate' => 1161.00,
                'hired_on' => '2026-12-23',
                'hours_week' => 32,
                'active_crew' => true,
                'language_name' => 'Camila Cunha Summitmill'
            ]
        );
        PaymentTrackerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Hotel crew 4 · Andre Duarte Summitmill · Summitmill'],
            [
                'crew_name' => 'Payment Tracker Hotel crew 4 · Andre Duarte Summitmill · Summitmill',
                'hourly_rate' => 1185.00,
                'hired_on' => '2026-12-24',
                'hours_week' => 37,
                'active_crew' => false,
                'language_name' => 'Andre Duarte Summitmill'
            ]
        );
        PaymentTrackerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Hotel supply 1 · Lucia Cunha Summitmill · Summitmill'],
            [
                'supplier_name' => 'Payment Tracker Hotel supply 1 · Lucia Cunha Summitmill · Summitmill',
                'pack_qty' => 22,
                'next_delivery' => '2026-12-21',
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Lucia Cunha Summitmill'
            ]
        );
        PaymentTrackerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Hotel supply 2 · Diego Duarte Summitmill · Summitmill'],
            [
                'supplier_name' => 'Payment Tracker Hotel supply 2 · Diego Duarte Summitmill · Summitmill',
                'pack_qty' => 27,
                'next_delivery' => '2026-12-22',
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Diego Duarte Summitmill'
            ]
        );
        PaymentTrackerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Hotel supply 3 · Valentina Cunha Summitmill · Summitmill'],
            [
                'supplier_name' => 'Payment Tracker Hotel supply 3 · Valentina Cunha Summitmill · Summitmill',
                'pack_qty' => 32,
                'next_delivery' => '2026-12-23',
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Valentina Cunha Summitmill'
            ]
        );
        PaymentTrackerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Hotel supply 4 · Noah Duarte Summitmill · Summitmill'],
            [
                'supplier_name' => 'Payment Tracker Hotel supply 4 · Noah Duarte Summitmill · Summitmill',
                'pack_qty' => 37,
                'next_delivery' => '2026-12-24',
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Noah Duarte Summitmill'
            ]
        );
        PaymentTrackerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Hotel diary 1 · Isabella Cunha Summitmill · Summitmill'],
            [
                'entry_title' => 'Payment Tracker Hotel diary 1 · Isabella Cunha Summitmill · Summitmill',
                'owner_name' => 'Isabella Cunha Summitmill',
                'severity' => 'info',
                'witness_name' => 'Isabella Cunha Summitmill',
                'cost_impact' => 1135.00,
                'public_flag' => true
            ]
        );
        PaymentTrackerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Hotel diary 2 · Leo Duarte Summitmill · Summitmill'],
            [
                'entry_title' => 'Payment Tracker Hotel diary 2 · Leo Duarte Summitmill · Summitmill',
                'owner_name' => 'Leo Duarte Summitmill',
                'severity' => 'watch',
                'witness_name' => 'Leo Duarte Summitmill',
                'cost_impact' => 1159.00,
                'public_flag' => false
            ]
        );
        PaymentTrackerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Hotel diary 3 · Maya Cunha Summitmill · Summitmill'],
            [
                'entry_title' => 'Payment Tracker Hotel diary 3 · Maya Cunha Summitmill · Summitmill',
                'owner_name' => 'Maya Cunha Summitmill',
                'severity' => 'act',
                'witness_name' => 'Maya Cunha Summitmill',
                'cost_impact' => 1183.00,
                'public_flag' => true
            ]
        );
        PaymentTrackerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Hotel diary 4 · Owen Duarte Summitmill · Summitmill'],
            [
                'entry_title' => 'Payment Tracker Hotel diary 4 · Owen Duarte Summitmill · Summitmill',
                'owner_name' => 'Owen Duarte Summitmill',
                'severity' => 'stop',
                'witness_name' => 'Owen Duarte Summitmill',
                'cost_impact' => 1207.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payment-tracker-hotel-open'],
            [
                'title' => 'How Summitmill opens Payment Tracker Hotel',
                'excerpt' => 'For hospitality in Mexico City, Summitmill uses Payment Tracker Hotel instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Summitmill in Mexico City runs Payment Tracker Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payment-tracker-hotel-monday'],
            [
                'title' => 'Payment Tracker Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Payment Tracker Hotel, then Money · Summitmill, then Diary · Summitmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
