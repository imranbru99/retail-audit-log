<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailAuditLogRecord;
use App\Models\RetailAuditLogParty;
use App\Models\RetailAuditLogCash;
use App\Models\RetailAuditLogCrew;
use App\Models\RetailAuditLogSupply;
use App\Models\RetailAuditLogDiary;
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
                'name' => 'Quietworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000065',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-audit-log.test'],
            [
                'name' => 'Elena Silva Quietworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000000651',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-audit-log.test'],
            [
                'name' => 'Jonas Horvat Quietworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000000652',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietworks',
            'legal_name' => 'Quietworks Retail Audit Log',
            'tagline' => 'Retail Audit Log in Rome',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '165 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000065',
            'company_email' => 'hello@retail-audit-log.test',
            'whatsapp' => '3900000065',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'QUIE-0065',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailAuditLogRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Audit Log record 1 · Elena Silva Quietworks · Quietworks'],
            [
                'counter_name' => 'Retail Audit Log record 1 · Elena Silva Quietworks · Quietworks',
                'sku_code' => 'Rome SKU 1',
                'aisle_code' => 'Rome Aisle 1',
                'floor_note' => 'Retail Audit Log record 1 · Elena Silva Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1275.00 EUR. It belongs on the Retail Audit Log book and is not reused by another application.',
                'quantity_count' => 67,
                'approved_flag' => true
            ]
        );
        RetailAuditLogRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Audit Log record 2 · Jonas Horvat Quietworks · Quietworks'],
            [
                'counter_name' => 'Retail Audit Log record 2 · Jonas Horvat Quietworks · Quietworks',
                'sku_code' => 'Rome SKU 2',
                'aisle_code' => 'Rome Aisle 2',
                'floor_note' => 'Retail Audit Log record 2 · Jonas Horvat Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1299.00 EUR. It belongs on the Retail Audit Log book and is not reused by another application.',
                'quantity_count' => 72,
                'approved_flag' => false
            ]
        );
        RetailAuditLogRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Audit Log record 3 · Ines Silva Quietworks · Quietworks'],
            [
                'counter_name' => 'Retail Audit Log record 3 · Ines Silva Quietworks · Quietworks',
                'sku_code' => 'Rome SKU 3',
                'aisle_code' => 'Rome Aisle 3',
                'floor_note' => 'Retail Audit Log record 3 · Ines Silva Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1323.00 EUR. It belongs on the Retail Audit Log book and is not reused by another application.',
                'quantity_count' => 77,
                'approved_flag' => true
            ]
        );
        RetailAuditLogRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Audit Log record 4 · Hugo Horvat Quietworks · Quietworks'],
            [
                'counter_name' => 'Retail Audit Log record 4 · Hugo Horvat Quietworks · Quietworks',
                'sku_code' => 'Rome SKU 4',
                'aisle_code' => 'Rome Aisle 4',
                'floor_note' => 'Retail Audit Log record 4 · Hugo Horvat Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1347.00 EUR. It belongs on the Retail Audit Log book and is not reused by another application.',
                'quantity_count' => 82,
                'approved_flag' => false
            ]
        );
        RetailAuditLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Audit Log party 1 · Greta Silva Quietworks · Quietworks'],
            [
                'shopper_name' => 'Retail Audit Log party 1 · Greta Silva Quietworks · Quietworks',
                'loyalty_code' => 'Rome Loyalty code 1',
                'visit_count' => 67,
                'last_visit_on' => '2026-12-12',
                'reference_code' => 'Rome Reference 1',
                'approved_flag' => true
            ]
        );
        RetailAuditLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Audit Log party 2 · Luca Horvat Quietworks · Quietworks'],
            [
                'shopper_name' => 'Retail Audit Log party 2 · Luca Horvat Quietworks · Quietworks',
                'loyalty_code' => 'Rome Loyalty code 2',
                'visit_count' => 72,
                'last_visit_on' => '2026-12-13',
                'reference_code' => 'Rome Reference 2',
                'approved_flag' => false
            ]
        );
        RetailAuditLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Audit Log party 3 · Freya Silva Quietworks · Quietworks'],
            [
                'shopper_name' => 'Retail Audit Log party 3 · Freya Silva Quietworks · Quietworks',
                'loyalty_code' => 'Rome Loyalty code 3',
                'visit_count' => 77,
                'last_visit_on' => '2026-12-14',
                'reference_code' => 'Rome Reference 3',
                'approved_flag' => true
            ]
        );
        RetailAuditLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Audit Log party 4 · Mateo Horvat Quietworks · Quietworks'],
            [
                'shopper_name' => 'Retail Audit Log party 4 · Mateo Horvat Quietworks · Quietworks',
                'loyalty_code' => 'Rome Loyalty code 4',
                'visit_count' => 82,
                'last_visit_on' => '2026-12-15',
                'reference_code' => 'Rome Reference 4',
                'approved_flag' => false
            ]
        );
        RetailAuditLogCash::query()->updateOrCreate(
            ['money_title' => 'Retail Audit Log cash 1 · Clara Silva Quietworks · Quietworks'],
            [
                'money_title' => 'Retail Audit Log cash 1 · Clara Silva Quietworks · Quietworks',
                'issued_on' => '2026-12-12',
                'net_amount' => 1297.00,
                'money_state' => 'draft',
                'approved_flag' => true,
                'money_note' => 'Retail Audit Log cash 1 · Clara Silva Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1297.00 EUR. It belongs on the Money · Quietworks book and is not reused by another application.'
            ]
        );
        RetailAuditLogCash::query()->updateOrCreate(
            ['money_title' => 'Retail Audit Log cash 2 · Soren Horvat Quietworks · Quietworks'],
            [
                'money_title' => 'Retail Audit Log cash 2 · Soren Horvat Quietworks · Quietworks',
                'issued_on' => '2026-12-13',
                'net_amount' => 1321.00,
                'money_state' => 'sent',
                'approved_flag' => false,
                'money_note' => 'Retail Audit Log cash 2 · Soren Horvat Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1321.00 EUR. It belongs on the Money · Quietworks book and is not reused by another application.'
            ]
        );
        RetailAuditLogCash::query()->updateOrCreate(
            ['money_title' => 'Retail Audit Log cash 3 · Petra Silva Quietworks · Quietworks'],
            [
                'money_title' => 'Retail Audit Log cash 3 · Petra Silva Quietworks · Quietworks',
                'issued_on' => '2026-12-14',
                'net_amount' => 1345.00,
                'money_state' => 'partial',
                'approved_flag' => true,
                'money_note' => 'Retail Audit Log cash 3 · Petra Silva Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1345.00 EUR. It belongs on the Money · Quietworks book and is not reused by another application.'
            ]
        );
        RetailAuditLogCash::query()->updateOrCreate(
            ['money_title' => 'Retail Audit Log cash 4 · Nolan Horvat Quietworks · Quietworks'],
            [
                'money_title' => 'Retail Audit Log cash 4 · Nolan Horvat Quietworks · Quietworks',
                'issued_on' => '2026-12-15',
                'net_amount' => 1369.00,
                'money_state' => 'paid',
                'approved_flag' => false,
                'money_note' => 'Retail Audit Log cash 4 · Nolan Horvat Quietworks · Quietworks is a retail row for Quietworks in Rome, Italy. The amount on this row is 1369.00 EUR. It belongs on the Money · Quietworks book and is not reused by another application.'
            ]
        );
        RetailAuditLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Audit Log crew 1 · Elena Silva Quietworks · Quietworks'],
            [
                'crew_name' => 'Retail Audit Log crew 1 · Elena Silva Quietworks · Quietworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-12',
                'skill_name' => 'Elena Silva Quietworks',
                'badge_code' => 'Rome Badge 1',
                'emergency_name' => 'Elena Silva Quietworks'
            ]
        );
        RetailAuditLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Audit Log crew 2 · Jonas Horvat Quietworks · Quietworks'],
            [
                'crew_name' => 'Retail Audit Log crew 2 · Jonas Horvat Quietworks · Quietworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-13',
                'skill_name' => 'Jonas Horvat Quietworks',
                'badge_code' => 'Rome Badge 2',
                'emergency_name' => 'Jonas Horvat Quietworks'
            ]
        );
        RetailAuditLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Audit Log crew 3 · Ines Silva Quietworks · Quietworks'],
            [
                'crew_name' => 'Retail Audit Log crew 3 · Ines Silva Quietworks · Quietworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-14',
                'skill_name' => 'Ines Silva Quietworks',
                'badge_code' => 'Rome Badge 3',
                'emergency_name' => 'Ines Silva Quietworks'
            ]
        );
        RetailAuditLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Audit Log crew 4 · Hugo Horvat Quietworks · Quietworks'],
            [
                'crew_name' => 'Retail Audit Log crew 4 · Hugo Horvat Quietworks · Quietworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-15',
                'skill_name' => 'Hugo Horvat Quietworks',
                'badge_code' => 'Rome Badge 4',
                'emergency_name' => 'Hugo Horvat Quietworks'
            ]
        );
        RetailAuditLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Audit Log supply 1 · Greta Silva Quietworks · Quietworks'],
            [
                'supplier_name' => 'Retail Audit Log supply 1 · Greta Silva Quietworks · Quietworks',
                'sku_code' => 'Rome Supplier SKU 1',
                'preferred' => true,
                'min_order' => 67,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Greta Silva Quietworks'
            ]
        );
        RetailAuditLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Audit Log supply 2 · Luca Horvat Quietworks · Quietworks'],
            [
                'supplier_name' => 'Retail Audit Log supply 2 · Luca Horvat Quietworks · Quietworks',
                'sku_code' => 'Rome Supplier SKU 2',
                'preferred' => false,
                'min_order' => 72,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Luca Horvat Quietworks'
            ]
        );
        RetailAuditLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Audit Log supply 3 · Freya Silva Quietworks · Quietworks'],
            [
                'supplier_name' => 'Retail Audit Log supply 3 · Freya Silva Quietworks · Quietworks',
                'sku_code' => 'Rome Supplier SKU 3',
                'preferred' => true,
                'min_order' => 77,
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Freya Silva Quietworks'
            ]
        );
        RetailAuditLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Audit Log supply 4 · Mateo Horvat Quietworks · Quietworks'],
            [
                'supplier_name' => 'Retail Audit Log supply 4 · Mateo Horvat Quietworks · Quietworks',
                'sku_code' => 'Rome Supplier SKU 4',
                'preferred' => false,
                'min_order' => 82,
                'contract_until' => '2026-12-15',
                'warehouse_name' => 'Mateo Horvat Quietworks'
            ]
        );
        RetailAuditLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Audit Log diary 1 · Clara Silva Quietworks · Quietworks'],
            [
                'entry_title' => 'Retail Audit Log diary 1 · Clara Silva Quietworks · Quietworks',
                'owner_name' => 'Clara Silva Quietworks',
                'location_name' => 'Clara Silva Quietworks',
                'follow_up_on' => '2026-12-12',
                'witness_name' => 'Clara Silva Quietworks',
                'public_flag' => true
            ]
        );
        RetailAuditLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Audit Log diary 2 · Soren Horvat Quietworks · Quietworks'],
            [
                'entry_title' => 'Retail Audit Log diary 2 · Soren Horvat Quietworks · Quietworks',
                'owner_name' => 'Soren Horvat Quietworks',
                'location_name' => 'Soren Horvat Quietworks',
                'follow_up_on' => '2026-12-13',
                'witness_name' => 'Soren Horvat Quietworks',
                'public_flag' => false
            ]
        );
        RetailAuditLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Audit Log diary 3 · Petra Silva Quietworks · Quietworks'],
            [
                'entry_title' => 'Retail Audit Log diary 3 · Petra Silva Quietworks · Quietworks',
                'owner_name' => 'Petra Silva Quietworks',
                'location_name' => 'Petra Silva Quietworks',
                'follow_up_on' => '2026-12-14',
                'witness_name' => 'Petra Silva Quietworks',
                'public_flag' => true
            ]
        );
        RetailAuditLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Audit Log diary 4 · Nolan Horvat Quietworks · Quietworks'],
            [
                'entry_title' => 'Retail Audit Log diary 4 · Nolan Horvat Quietworks · Quietworks',
                'owner_name' => 'Nolan Horvat Quietworks',
                'location_name' => 'Nolan Horvat Quietworks',
                'follow_up_on' => '2026-12-15',
                'witness_name' => 'Nolan Horvat Quietworks',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-audit-log-open'],
            [
                'title' => 'How Quietworks opens Retail Audit Log',
                'excerpt' => 'Retail Audit Log is the operating desk Quietworks uses in Rome for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Quietworks in Rome runs Retail Audit Log from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-audit-log-monday'],
            [
                'title' => 'Retail Audit Log Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Audit Log, then Money · Quietworks, then Diary · Quietworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
