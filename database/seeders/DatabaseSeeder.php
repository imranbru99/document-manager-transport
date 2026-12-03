<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DocumentManagerTransportRecord;
use App\Models\DocumentManagerTransportParty;
use App\Models\DocumentManagerTransportCash;
use App\Models\DocumentManagerTransportCrew;
use App\Models\DocumentManagerTransportSupply;
use App\Models\DocumentManagerTransportDiary;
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
                'name' => 'Civicline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000468',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@document-manager-transport.test'],
            [
                'name' => 'Mateo Fernandes Civicline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000004681',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@document-manager-transport.test'],
            [
                'name' => 'Sofia Ibarra Civicline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000004682',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicline',
            'legal_name' => 'Civicline Document Manager Transport',
            'tagline' => 'Document Manager Transport in Mexico City',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '568 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000468',
            'company_email' => 'hello@document-manager-transport.test',
            'whatsapp' => '5200000468',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'CIVI-0468',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DocumentManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Document Manager Transport record 1 · Mateo Fernandes Civicline · Civicline'],
            [
                'unit_code' => 'Document Manager Transport record 1 · Mateo Fernandes Civicline · Civicline',
                'plate_no' => 'Mexico City Plate 1',
                'delivered' => true,
                'reference_code' => 'Mexico City Reference 1',
                'money_amount' => 4132.00,
                'source_name' => 'Mateo Fernandes Civicline'
            ]
        );
        DocumentManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Document Manager Transport record 2 · Sofia Ibarra Civicline · Civicline'],
            [
                'unit_code' => 'Document Manager Transport record 2 · Sofia Ibarra Civicline · Civicline',
                'plate_no' => 'Mexico City Plate 2',
                'delivered' => false,
                'reference_code' => 'Mexico City Reference 2',
                'money_amount' => 4156.00,
                'source_name' => 'Sofia Ibarra Civicline'
            ]
        );
        DocumentManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Document Manager Transport record 3 · Camila Fernandes Civicline · Civicline'],
            [
                'unit_code' => 'Document Manager Transport record 3 · Camila Fernandes Civicline · Civicline',
                'plate_no' => 'Mexico City Plate 3',
                'delivered' => true,
                'reference_code' => 'Mexico City Reference 3',
                'money_amount' => 4180.00,
                'source_name' => 'Camila Fernandes Civicline'
            ]
        );
        DocumentManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Document Manager Transport record 4 · Andre Ibarra Civicline · Civicline'],
            [
                'unit_code' => 'Document Manager Transport record 4 · Andre Ibarra Civicline · Civicline',
                'plate_no' => 'Mexico City Plate 4',
                'delivered' => false,
                'reference_code' => 'Mexico City Reference 4',
                'money_amount' => 4204.00,
                'source_name' => 'Andre Ibarra Civicline'
            ]
        );
        DocumentManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Transport party 1 · Lucia Fernandes Civicline · Civicline'],
            [
                'account_name' => 'Document Manager Transport party 1 · Lucia Fernandes Civicline · Civicline',
                'contact_name' => 'Lucia Fernandes Civicline',
                'credit_ok' => true,
                'owner_name' => 'Lucia Fernandes Civicline',
                'location_name' => 'Lucia Fernandes Civicline',
                'sequence_no' => 20
            ]
        );
        DocumentManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Transport party 2 · Diego Ibarra Civicline · Civicline'],
            [
                'account_name' => 'Document Manager Transport party 2 · Diego Ibarra Civicline · Civicline',
                'contact_name' => 'Diego Ibarra Civicline',
                'credit_ok' => false,
                'owner_name' => 'Diego Ibarra Civicline',
                'location_name' => 'Diego Ibarra Civicline',
                'sequence_no' => 25
            ]
        );
        DocumentManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Transport party 3 · Valentina Fernandes Civicline · Civicline'],
            [
                'account_name' => 'Document Manager Transport party 3 · Valentina Fernandes Civicline · Civicline',
                'contact_name' => 'Valentina Fernandes Civicline',
                'credit_ok' => true,
                'owner_name' => 'Valentina Fernandes Civicline',
                'location_name' => 'Valentina Fernandes Civicline',
                'sequence_no' => 30
            ]
        );
        DocumentManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Transport party 4 · Noah Ibarra Civicline · Civicline'],
            [
                'account_name' => 'Document Manager Transport party 4 · Noah Ibarra Civicline · Civicline',
                'contact_name' => 'Noah Ibarra Civicline',
                'credit_ok' => false,
                'owner_name' => 'Noah Ibarra Civicline',
                'location_name' => 'Noah Ibarra Civicline',
                'sequence_no' => 35
            ]
        );
        DocumentManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Transport cash 1 · Isabella Fernandes Civicline · Civicline'],
            [
                'money_title' => 'Document Manager Transport cash 1 · Isabella Fernandes Civicline · Civicline',
                'payer_name' => 'Isabella Fernandes Civicline',
                'issued_on' => '2026-12-10',
                'paid_amount' => 4154.00,
                'receipt_sent' => true,
                'late_fee' => 4154.00
            ]
        );
        DocumentManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Transport cash 2 · Leo Ibarra Civicline · Civicline'],
            [
                'money_title' => 'Document Manager Transport cash 2 · Leo Ibarra Civicline · Civicline',
                'payer_name' => 'Leo Ibarra Civicline',
                'issued_on' => '2026-12-11',
                'paid_amount' => 4178.00,
                'receipt_sent' => false,
                'late_fee' => 4178.00
            ]
        );
        DocumentManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Transport cash 3 · Maya Fernandes Civicline · Civicline'],
            [
                'money_title' => 'Document Manager Transport cash 3 · Maya Fernandes Civicline · Civicline',
                'payer_name' => 'Maya Fernandes Civicline',
                'issued_on' => '2026-12-12',
                'paid_amount' => 4202.00,
                'receipt_sent' => true,
                'late_fee' => 4202.00
            ]
        );
        DocumentManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Transport cash 4 · Owen Ibarra Civicline · Civicline'],
            [
                'money_title' => 'Document Manager Transport cash 4 · Owen Ibarra Civicline · Civicline',
                'payer_name' => 'Owen Ibarra Civicline',
                'issued_on' => '2026-12-13',
                'paid_amount' => 4226.00,
                'receipt_sent' => false,
                'late_fee' => 4226.00
            ]
        );
        DocumentManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Transport crew 1 · Mateo Fernandes Civicline · Civicline'],
            [
                'crew_name' => 'Document Manager Transport crew 1 · Mateo Fernandes Civicline · Civicline',
                'role_title' => 'Mexico City Role title 1',
                'hourly_rate' => 4165.00,
                'phone_no' => 'Mexico City Phone 1',
                'skill_name' => 'Mateo Fernandes Civicline',
                'emergency_name' => 'Mateo Fernandes Civicline'
            ]
        );
        DocumentManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Transport crew 2 · Sofia Ibarra Civicline · Civicline'],
            [
                'crew_name' => 'Document Manager Transport crew 2 · Sofia Ibarra Civicline · Civicline',
                'role_title' => 'Mexico City Role title 2',
                'hourly_rate' => 4189.00,
                'phone_no' => 'Mexico City Phone 2',
                'skill_name' => 'Sofia Ibarra Civicline',
                'emergency_name' => 'Sofia Ibarra Civicline'
            ]
        );
        DocumentManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Transport crew 3 · Camila Fernandes Civicline · Civicline'],
            [
                'crew_name' => 'Document Manager Transport crew 3 · Camila Fernandes Civicline · Civicline',
                'role_title' => 'Mexico City Role title 3',
                'hourly_rate' => 4213.00,
                'phone_no' => 'Mexico City Phone 3',
                'skill_name' => 'Camila Fernandes Civicline',
                'emergency_name' => 'Camila Fernandes Civicline'
            ]
        );
        DocumentManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Transport crew 4 · Andre Ibarra Civicline · Civicline'],
            [
                'crew_name' => 'Document Manager Transport crew 4 · Andre Ibarra Civicline · Civicline',
                'role_title' => 'Mexico City Role title 4',
                'hourly_rate' => 4237.00,
                'phone_no' => 'Mexico City Phone 4',
                'skill_name' => 'Andre Ibarra Civicline',
                'emergency_name' => 'Andre Ibarra Civicline'
            ]
        );
        DocumentManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Transport supply 1 · Lucia Fernandes Civicline · Civicline'],
            [
                'supplier_name' => 'Document Manager Transport supply 1 · Lucia Fernandes Civicline · Civicline',
                'item_name' => 'Lucia Fernandes Civicline',
                'pack_qty' => 20,
                'contact_name' => 'Lucia Fernandes Civicline',
                'min_order' => 20,
                'currency_code' => 'Mexico City Currency 1'
            ]
        );
        DocumentManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Transport supply 2 · Diego Ibarra Civicline · Civicline'],
            [
                'supplier_name' => 'Document Manager Transport supply 2 · Diego Ibarra Civicline · Civicline',
                'item_name' => 'Diego Ibarra Civicline',
                'pack_qty' => 25,
                'contact_name' => 'Diego Ibarra Civicline',
                'min_order' => 25,
                'currency_code' => 'Mexico City Currency 2'
            ]
        );
        DocumentManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Transport supply 3 · Valentina Fernandes Civicline · Civicline'],
            [
                'supplier_name' => 'Document Manager Transport supply 3 · Valentina Fernandes Civicline · Civicline',
                'item_name' => 'Valentina Fernandes Civicline',
                'pack_qty' => 30,
                'contact_name' => 'Valentina Fernandes Civicline',
                'min_order' => 30,
                'currency_code' => 'Mexico City Currency 3'
            ]
        );
        DocumentManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Transport supply 4 · Noah Ibarra Civicline · Civicline'],
            [
                'supplier_name' => 'Document Manager Transport supply 4 · Noah Ibarra Civicline · Civicline',
                'item_name' => 'Noah Ibarra Civicline',
                'pack_qty' => 35,
                'contact_name' => 'Noah Ibarra Civicline',
                'min_order' => 35,
                'currency_code' => 'Mexico City Currency 4'
            ]
        );
        DocumentManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Transport diary 1 · Isabella Fernandes Civicline · Civicline'],
            [
                'entry_title' => 'Document Manager Transport diary 1 · Isabella Fernandes Civicline · Civicline',
                'happened_on' => '2026-12-10',
                'location_name' => 'Isabella Fernandes Civicline',
                'closed_flag' => true,
                'next_step' => 'Mexico City Next step 1',
                'diary_note' => 'Document Manager Transport diary 1 · Isabella Fernandes Civicline · Civicline is a transport row for Civicline in Mexico City, Mexico. The amount on this row is 4187.00 MXN. It belongs on the Diary · Civicline book and is not reused by another application.'
            ]
        );
        DocumentManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Transport diary 2 · Leo Ibarra Civicline · Civicline'],
            [
                'entry_title' => 'Document Manager Transport diary 2 · Leo Ibarra Civicline · Civicline',
                'happened_on' => '2026-12-11',
                'location_name' => 'Leo Ibarra Civicline',
                'closed_flag' => false,
                'next_step' => 'Mexico City Next step 2',
                'diary_note' => 'Document Manager Transport diary 2 · Leo Ibarra Civicline · Civicline is a transport row for Civicline in Mexico City, Mexico. The amount on this row is 4211.00 MXN. It belongs on the Diary · Civicline book and is not reused by another application.'
            ]
        );
        DocumentManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Transport diary 3 · Maya Fernandes Civicline · Civicline'],
            [
                'entry_title' => 'Document Manager Transport diary 3 · Maya Fernandes Civicline · Civicline',
                'happened_on' => '2026-12-12',
                'location_name' => 'Maya Fernandes Civicline',
                'closed_flag' => true,
                'next_step' => 'Mexico City Next step 3',
                'diary_note' => 'Document Manager Transport diary 3 · Maya Fernandes Civicline · Civicline is a transport row for Civicline in Mexico City, Mexico. The amount on this row is 4235.00 MXN. It belongs on the Diary · Civicline book and is not reused by another application.'
            ]
        );
        DocumentManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Transport diary 4 · Owen Ibarra Civicline · Civicline'],
            [
                'entry_title' => 'Document Manager Transport diary 4 · Owen Ibarra Civicline · Civicline',
                'happened_on' => '2026-12-13',
                'location_name' => 'Owen Ibarra Civicline',
                'closed_flag' => false,
                'next_step' => 'Mexico City Next step 4',
                'diary_note' => 'Document Manager Transport diary 4 · Owen Ibarra Civicline · Civicline is a transport row for Civicline in Mexico City, Mexico. The amount on this row is 4259.00 MXN. It belongs on the Diary · Civicline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'document-manager-transport-open'],
            [
                'title' => 'How Civicline opens Document Manager Transport',
                'excerpt' => 'Document Manager Transport at Civicline is how a Mexico City fleet opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Civicline in Mexico City runs Document Manager Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'document-manager-transport-monday'],
            [
                'title' => 'Document Manager Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Document Manager Transport, then Money · Civicline, then Diary · Civicline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
