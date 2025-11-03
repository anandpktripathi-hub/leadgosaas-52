<?php
namespace Database\Seeders;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlansTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Plan::create(
            [
                'name' => 'Free Plan',
                'monthly_price' => 0,
                'annual_price' => 0,
                'company_storage' => 1024,
                'status' => 1,
                'trial_days' => 0,
                'max_users' => 5,
                'max_clients' => 5,
                'max_deals' => 20,
                'company_storage' => 1024,
            ]
        );
    }
}
