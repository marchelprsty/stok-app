<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = ['Pcs', 'Kg', 'Liter', 'Box', 'Pack','Meter','Yard','Rol','Botol','Lusin','Lembar'];
        foreach ($units as $u) {
            Unit::create(['nama' => $u]);
        }
    }
}
