<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\DeliveryArea;
use App\Models\DeliveryZone;
use App\Models\Faq;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // First create seed data
        $this->call(SiteContentSeeder::class);

        // Then create admin user(s)
        $this->call(AdminUserSeeder::class);
    }
}