<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User();
        $admin->name = 'InternHub Admin';
        $admin->email = 'admin@internhub.test';
        $admin->password = Hash::make('Admin#Intern2026!');
        $admin->role = 'admin';
        $admin->save();

        $student1 = new User();
        $student1->name = 'Student One';
        $student1->email = 'student1@internhub.test';
        $student1->password = Hash::make('Student#One2026!');
        $student1->save();

        $student2 = new User();
        $student2->name = 'Student Two';
        $student2->email = 'student2@internhub.test';
        $student2->password = Hash::make('Student#Two2026!');
        $student2->save();
    }
}