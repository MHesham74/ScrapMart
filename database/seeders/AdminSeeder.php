<?php

namespace Database\Seeders;

use App\Models\Admin\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::Create([
            'name' => "admin",
            'email' => "admin@admin.com",
            'phone' => "01091743895",
            'password' => Hash::make('Admin@123'),
        ]);
    }
}
