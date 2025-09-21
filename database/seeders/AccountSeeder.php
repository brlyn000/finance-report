<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // ASET (1xxx)
            // Aset Lancar (11xx)
            ['code' => '1101', 'name' => 'Kas', 'type' => 'asset', 'subtype' => 'current_asset'],
            ['code' => '1102', 'name' => 'Bank', 'type' => 'asset', 'subtype' => 'current_asset'],
            ['code' => '1103', 'name' => 'Piutang Usaha', 'type' => 'asset', 'subtype' => 'current_asset'],
            ['code' => '1104', 'name' => 'Piutang Lain-lain', 'type' => 'asset', 'subtype' => 'current_asset'],
            ['code' => '1105', 'name' => 'Perlengkapan', 'type' => 'asset', 'subtype' => 'current_asset'],
            ['code' => '1106', 'name' => 'Uang Muka', 'type' => 'asset', 'subtype' => 'current_asset'],
            
            // Aset Tidak Lancar (12xx)
            ['code' => '1201', 'name' => 'Tanah', 'type' => 'asset', 'subtype' => 'non_current_asset'],
            ['code' => '1202', 'name' => 'Gedung', 'type' => 'asset', 'subtype' => 'non_current_asset'],
            ['code' => '1203', 'name' => 'Peralatan & Inventaris', 'type' => 'asset', 'subtype' => 'non_current_asset'],
            ['code' => '1204', 'name' => 'Akumulasi Penyusutan (-)', 'type' => 'asset', 'subtype' => 'non_current_asset'],
            ['code' => '1299', 'name' => 'Aset Lain-lain', 'type' => 'asset', 'subtype' => 'non_current_asset'],
            
            // LIABILITAS (2xxx)
            // Liabilitas Jangka Pendek (21xx)
            ['code' => '2101', 'name' => 'Utang Usaha', 'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2102', 'name' => 'Utang Gaji', 'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2103', 'name' => 'Utang Pajak', 'type' => 'liability', 'subtype' => 'current_liability'],
            ['code' => '2104', 'name' => 'Biaya Masih Harus Dibayar', 'type' => 'liability', 'subtype' => 'current_liability'],
            
            // Liabilitas Jangka Panjang (22xx)
            ['code' => '2201', 'name' => 'Utang Bank', 'type' => 'liability', 'subtype' => 'long_term_liability'],
            ['code' => '2202', 'name' => 'Utang Obligasi', 'type' => 'liability', 'subtype' => 'long_term_liability'],
            
            // EKUITAS (3xxx)
            ['code' => '3101', 'name' => 'Modal Disetor', 'type' => 'equity', 'subtype' => 'equity'],
            ['code' => '3102', 'name' => 'Laba Ditahan', 'type' => 'equity', 'subtype' => 'equity'],
            ['code' => '3103', 'name' => 'Prive', 'type' => 'equity', 'subtype' => 'equity'],
            
            // PENDAPATAN (4xxx)
            ['code' => '4101', 'name' => 'Pendapatan Jasa', 'type' => 'revenue', 'subtype' => 'revenue'],
            ['code' => '4199', 'name' => 'Pendapatan Lain-lain', 'type' => 'revenue', 'subtype' => 'revenue'],
            
            // BEBAN (5xxx)
            // Beban Pokok Jasa (51xx)
            ['code' => '5101', 'name' => 'Beban Tenaga Kerja Langsung', 'type' => 'expense', 'subtype' => 'cost_of_service'],
            ['code' => '5102', 'name' => 'Beban Material / Perlengkapan', 'type' => 'expense', 'subtype' => 'cost_of_service'],
            
            // Beban Operasional (52xx)
            ['code' => '5201', 'name' => 'Beban Gaji & Upah', 'type' => 'expense', 'subtype' => 'operating_expense'],
            ['code' => '5202', 'name' => 'Beban Sewa', 'type' => 'expense', 'subtype' => 'operating_expense'],
            ['code' => '5203', 'name' => 'Beban Listrik, Air, Telepon', 'type' => 'expense', 'subtype' => 'operating_expense'],
            ['code' => '5204', 'name' => 'Beban Perlengkapan Kantor', 'type' => 'expense', 'subtype' => 'operating_expense'],
            ['code' => '5205', 'name' => 'Beban Penyusutan', 'type' => 'expense', 'subtype' => 'operating_expense'],
            ['code' => '5206', 'name' => 'Beban Administrasi & Umum', 'type' => 'expense', 'subtype' => 'operating_expense'],
            ['code' => '5207', 'name' => 'Beban Pemasaran', 'type' => 'expense', 'subtype' => 'operating_expense'],
            
            // Beban Lain-lain (53xx)
            ['code' => '5301', 'name' => 'Beban Bunga', 'type' => 'expense', 'subtype' => 'other_expense'],
            ['code' => '5302', 'name' => 'Beban Pajak', 'type' => 'expense', 'subtype' => 'other_expense'],
        ];

        foreach ($accounts as $account) {
            Account::create($account);
        }
    }
}
