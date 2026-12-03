<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerPortalWholesaleRecord;
use App\Models\CustomerPortalWholesaleParty;
use App\Models\CustomerPortalWholesaleCash;
use App\Models\CustomerPortalWholesaleCrew;
use App\Models\CustomerPortalWholesaleSupply;
use App\Models\CustomerPortalWholesaleDiary;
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
                'name' => 'Umberbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000797',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-portal-wholesale.test'],
            [
                'name' => 'Elena Vogel Umberbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000007971',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-portal-wholesale.test'],
            [
                'name' => 'Jonas Novak Umberbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000007972',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberbarn',
            'legal_name' => 'Umberbarn Customer Portal Wholesale',
            'tagline' => 'Customer Portal Wholesale in Berlin',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '897 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000797',
            'company_email' => 'hello@customer-portal-wholesale.test',
            'whatsapp' => '4900000797',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'UMBE-0797',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerPortalWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Portal Wholesale record 1 · Elena Vogel Umberbarn · Umberbarn'],
            [
                'order_no' => 'Customer Portal Wholesale record 1 · Elena Vogel Umberbarn · Umberbarn',
                'account_name' => 'Elena Vogel Umberbarn',
                'priority_band' => 'low',
                'tax_amount' => 783.00,
                'balance_due' => 783.00,
                'renewal_on' => '2026-12-15'
            ]
        );
        CustomerPortalWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Portal Wholesale record 2 · Jonas Novak Umberbarn · Umberbarn'],
            [
                'order_no' => 'Customer Portal Wholesale record 2 · Jonas Novak Umberbarn · Umberbarn',
                'account_name' => 'Jonas Novak Umberbarn',
                'priority_band' => 'normal',
                'tax_amount' => 807.00,
                'balance_due' => 807.00,
                'renewal_on' => '2026-12-16'
            ]
        );
        CustomerPortalWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Portal Wholesale record 3 · Ines Vogel Umberbarn · Umberbarn'],
            [
                'order_no' => 'Customer Portal Wholesale record 3 · Ines Vogel Umberbarn · Umberbarn',
                'account_name' => 'Ines Vogel Umberbarn',
                'priority_band' => 'high',
                'tax_amount' => 831.00,
                'balance_due' => 831.00,
                'renewal_on' => '2026-12-17'
            ]
        );
        CustomerPortalWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Portal Wholesale record 4 · Hugo Novak Umberbarn · Umberbarn'],
            [
                'order_no' => 'Customer Portal Wholesale record 4 · Hugo Novak Umberbarn · Umberbarn',
                'account_name' => 'Hugo Novak Umberbarn',
                'priority_band' => 'urgent',
                'tax_amount' => 855.00,
                'balance_due' => 855.00,
                'renewal_on' => '2026-12-18'
            ]
        );
        CustomerPortalWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Wholesale party 1 · Greta Vogel Umberbarn · Umberbarn'],
            [
                'account_name' => 'Customer Portal Wholesale party 1 · Greta Vogel Umberbarn · Umberbarn',
                'contact_name' => 'Greta Vogel Umberbarn',
                'channel_name' => 'Greta Vogel Umberbarn',
                'quantity_count' => 79,
                'money_amount' => 794.00,
                'handler_name' => 'Greta Vogel Umberbarn'
            ]
        );
        CustomerPortalWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Wholesale party 2 · Luca Novak Umberbarn · Umberbarn'],
            [
                'account_name' => 'Customer Portal Wholesale party 2 · Luca Novak Umberbarn · Umberbarn',
                'contact_name' => 'Luca Novak Umberbarn',
                'channel_name' => 'Luca Novak Umberbarn',
                'quantity_count' => 84,
                'money_amount' => 818.00,
                'handler_name' => 'Luca Novak Umberbarn'
            ]
        );
        CustomerPortalWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Wholesale party 3 · Freya Vogel Umberbarn · Umberbarn'],
            [
                'account_name' => 'Customer Portal Wholesale party 3 · Freya Vogel Umberbarn · Umberbarn',
                'contact_name' => 'Freya Vogel Umberbarn',
                'channel_name' => 'Freya Vogel Umberbarn',
                'quantity_count' => 89,
                'money_amount' => 842.00,
                'handler_name' => 'Freya Vogel Umberbarn'
            ]
        );
        CustomerPortalWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Wholesale party 4 · Mateo Novak Umberbarn · Umberbarn'],
            [
                'account_name' => 'Customer Portal Wholesale party 4 · Mateo Novak Umberbarn · Umberbarn',
                'contact_name' => 'Mateo Novak Umberbarn',
                'channel_name' => 'Mateo Novak Umberbarn',
                'quantity_count' => 4,
                'money_amount' => 866.00,
                'handler_name' => 'Mateo Novak Umberbarn'
            ]
        );
        CustomerPortalWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Portal Wholesale cash 1 · Clara Vogel Umberbarn · Umberbarn'],
            [
                'currency_code' => 'Customer Portal Wholesale cash 1 · Clara Vogel Umberbarn · Umberbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-15',
                'net_amount' => 805.00,
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        CustomerPortalWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Portal Wholesale cash 2 · Soren Novak Umberbarn · Umberbarn'],
            [
                'currency_code' => 'Customer Portal Wholesale cash 2 · Soren Novak Umberbarn · Umberbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-16',
                'net_amount' => 829.00,
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        CustomerPortalWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Portal Wholesale cash 3 · Petra Vogel Umberbarn · Umberbarn'],
            [
                'currency_code' => 'Customer Portal Wholesale cash 3 · Petra Vogel Umberbarn · Umberbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-17',
                'net_amount' => 853.00,
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        CustomerPortalWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Portal Wholesale cash 4 · Nolan Novak Umberbarn · Umberbarn'],
            [
                'currency_code' => 'Customer Portal Wholesale cash 4 · Nolan Novak Umberbarn · Umberbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-18',
                'net_amount' => 877.00,
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        CustomerPortalWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Customer Portal Wholesale crew 1 · Elena Vogel Umberbarn · Umberbarn'],
            [
                'station_name' => 'Customer Portal Wholesale crew 1 · Elena Vogel Umberbarn · Umberbarn',
                'skill_name' => 'Elena Vogel Umberbarn',
                'crew_note' => 'Customer Portal Wholesale crew 1 · Elena Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 816.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'shift_name' => 'open',
                'hired_on' => '2026-12-15',
                'active_crew' => true
            ]
        );
        CustomerPortalWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Customer Portal Wholesale crew 2 · Jonas Novak Umberbarn · Umberbarn'],
            [
                'station_name' => 'Customer Portal Wholesale crew 2 · Jonas Novak Umberbarn · Umberbarn',
                'skill_name' => 'Jonas Novak Umberbarn',
                'crew_note' => 'Customer Portal Wholesale crew 2 · Jonas Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 840.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-16',
                'active_crew' => false
            ]
        );
        CustomerPortalWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Customer Portal Wholesale crew 3 · Ines Vogel Umberbarn · Umberbarn'],
            [
                'station_name' => 'Customer Portal Wholesale crew 3 · Ines Vogel Umberbarn · Umberbarn',
                'skill_name' => 'Ines Vogel Umberbarn',
                'crew_note' => 'Customer Portal Wholesale crew 3 · Ines Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 864.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'shift_name' => 'close',
                'hired_on' => '2026-12-17',
                'active_crew' => true
            ]
        );
        CustomerPortalWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Customer Portal Wholesale crew 4 · Hugo Novak Umberbarn · Umberbarn'],
            [
                'station_name' => 'Customer Portal Wholesale crew 4 · Hugo Novak Umberbarn · Umberbarn',
                'skill_name' => 'Hugo Novak Umberbarn',
                'crew_note' => 'Customer Portal Wholesale crew 4 · Hugo Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 888.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'shift_name' => 'night',
                'hired_on' => '2026-12-18',
                'active_crew' => false
            ]
        );
        CustomerPortalWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Wholesale supply 1 · Greta Vogel Umberbarn · Umberbarn'],
            [
                'sku_code' => 'Customer Portal Wholesale supply 1 · Greta Vogel Umberbarn · Umberbarn',
                'next_delivery' => '2026-12-15',
                'preferred' => true,
                'contact_name' => 'Greta Vogel Umberbarn',
                'contract_until' => '2026-12-15',
                'supply_note' => 'Customer Portal Wholesale supply 1 · Greta Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 827.00 EUR. It belongs on the Suppliers · Customer Portal Wholesale book and is not reused by another application.'
            ]
        );
        CustomerPortalWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Wholesale supply 2 · Luca Novak Umberbarn · Umberbarn'],
            [
                'sku_code' => 'Customer Portal Wholesale supply 2 · Luca Novak Umberbarn · Umberbarn',
                'next_delivery' => '2026-12-16',
                'preferred' => false,
                'contact_name' => 'Luca Novak Umberbarn',
                'contract_until' => '2026-12-16',
                'supply_note' => 'Customer Portal Wholesale supply 2 · Luca Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 851.00 EUR. It belongs on the Suppliers · Customer Portal Wholesale book and is not reused by another application.'
            ]
        );
        CustomerPortalWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Wholesale supply 3 · Freya Vogel Umberbarn · Umberbarn'],
            [
                'sku_code' => 'Customer Portal Wholesale supply 3 · Freya Vogel Umberbarn · Umberbarn',
                'next_delivery' => '2026-12-17',
                'preferred' => true,
                'contact_name' => 'Freya Vogel Umberbarn',
                'contract_until' => '2026-12-17',
                'supply_note' => 'Customer Portal Wholesale supply 3 · Freya Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 875.00 EUR. It belongs on the Suppliers · Customer Portal Wholesale book and is not reused by another application.'
            ]
        );
        CustomerPortalWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Wholesale supply 4 · Mateo Novak Umberbarn · Umberbarn'],
            [
                'sku_code' => 'Customer Portal Wholesale supply 4 · Mateo Novak Umberbarn · Umberbarn',
                'next_delivery' => '2026-12-18',
                'preferred' => false,
                'contact_name' => 'Mateo Novak Umberbarn',
                'contract_until' => '2026-12-18',
                'supply_note' => 'Customer Portal Wholesale supply 4 · Mateo Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 899.00 EUR. It belongs on the Suppliers · Customer Portal Wholesale book and is not reused by another application.'
            ]
        );
        CustomerPortalWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Customer Portal Wholesale diary 1 · Clara Vogel Umberbarn · Umberbarn'],
            [
                'witness_name' => 'Customer Portal Wholesale diary 1 · Clara Vogel Umberbarn · Umberbarn',
                'public_flag' => true,
                'diary_note' => 'Customer Portal Wholesale diary 1 · Clara Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 838.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'happened_at' => '2026-12-15 08:15:00',
                'entry_body' => 'Customer Portal Wholesale diary 1 · Clara Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 838.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        CustomerPortalWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Customer Portal Wholesale diary 2 · Soren Novak Umberbarn · Umberbarn'],
            [
                'witness_name' => 'Customer Portal Wholesale diary 2 · Soren Novak Umberbarn · Umberbarn',
                'public_flag' => false,
                'diary_note' => 'Customer Portal Wholesale diary 2 · Soren Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 862.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'happened_at' => '2026-12-16 09:15:00',
                'entry_body' => 'Customer Portal Wholesale diary 2 · Soren Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 862.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        CustomerPortalWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Customer Portal Wholesale diary 3 · Petra Vogel Umberbarn · Umberbarn'],
            [
                'witness_name' => 'Customer Portal Wholesale diary 3 · Petra Vogel Umberbarn · Umberbarn',
                'public_flag' => true,
                'diary_note' => 'Customer Portal Wholesale diary 3 · Petra Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 886.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'happened_at' => '2026-12-17 10:15:00',
                'entry_body' => 'Customer Portal Wholesale diary 3 · Petra Vogel Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 886.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        CustomerPortalWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Customer Portal Wholesale diary 4 · Nolan Novak Umberbarn · Umberbarn'],
            [
                'witness_name' => 'Customer Portal Wholesale diary 4 · Nolan Novak Umberbarn · Umberbarn',
                'public_flag' => false,
                'diary_note' => 'Customer Portal Wholesale diary 4 · Nolan Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 910.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'happened_at' => '2026-12-18 11:15:00',
                'entry_body' => 'Customer Portal Wholesale diary 4 · Nolan Novak Umberbarn · Umberbarn is a wholesale row for Umberbarn in Berlin, Germany. The amount on this row is 910.00 EUR. It belongs on the Diary · Umberbarn book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-portal-wholesale-open'],
            [
                'title' => 'How Umberbarn opens Customer Portal Wholesale',
                'excerpt' => 'Open Umberbarn when the warehouse in Berlin needs Customer Portal Wholesale handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Umberbarn in Berlin runs Customer Portal Wholesale from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-portal-wholesale-monday'],
            [
                'title' => 'Customer Portal Wholesale Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Customer Portal Wholesale, then Money · Umberbarn, then Diary · Umberbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
