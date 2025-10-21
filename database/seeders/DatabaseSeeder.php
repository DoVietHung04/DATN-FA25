<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            // Seeders cơ bản
            CategorySeeder::class,
            PublisherSeeder::class,
            FacultySeeder::class,
            DepartmentSeeder::class,
            LibrarianSeeder::class,
            
            // Seeders phụ thuộc
            BookSeeder::class,
            PurchasableBookSeeder::class,
            ReaderUserSeeder::class,
            SampleDataSeeder::class,
            RolePermissionSeeder::class,
            NotificationTemplateSeeder::class,
            ViolationSeeder::class,
        ]);
    }
}
