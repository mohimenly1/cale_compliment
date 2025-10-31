<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // استدعاء ملف الـ Seeder الخاص بالأدمن
        $this->call([
            AdminUserSeeder::class,
        ]);

        // يمكنك إضافة seeders أخرى هنا في المستقبل
        // مثال: $this->call(ComplaintSeeder::class);
    }
}