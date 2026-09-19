<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Link;
use App\Models\LinkClick;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AnalyticsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Find or create admin user
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password'), 'is_admin' => true]
        );

        // Create a couple of links
        $link1 = Link::firstOrCreate(
            ['url' => 'https://www.google.com', 'user_id' => $user->id],
            ['shortened_url' => Str::random(6)]
        );

        $link2 = Link::firstOrCreate(
            ['url' => 'https://www.github.com', 'user_id' => $user->id],
            ['shortened_url' => Str::random(6)]
        );

        $countries = [
            ['name' => 'United States', 'cities' => ['New York', 'San Francisco', 'Chicago', 'Austin']],
            ['name' => 'India', 'cities' => ['Mumbai', 'Delhi', 'Bangalore', 'Hyderabad']],
            ['name' => 'United Kingdom', 'cities' => ['London', 'Manchester', 'Birmingham']],
            ['name' => 'Canada', 'cities' => ['Toronto', 'Vancouver', 'Montreal']],
            ['name' => 'Germany', 'cities' => ['Berlin', 'Munich', 'Hamburg']],
        ];

        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge', 'Opera'];
        $osList   = ['Windows', 'macOS', 'Linux', 'iOS', 'Android'];
        $devices  = ['desktop', 'mobile', 'tablet'];
        $referrers = ['https://twitter.com/', 'https://facebook.com/', 'https://github.com/', 'Direct', 'https://linkedin.com/'];

        $links = [$link1, $link2];

        echo "Seeding analytics data...\n";

        // Seed 500 clicks spread over the last 30 days
        for ($i = 0; $i < 500; $i++) {
            $link = $links[array_rand($links)];
            $country = $countries[array_rand($countries)];
            $city = $country['cities'][array_rand($country['cities'])];
            $os = $osList[array_rand($osList)];
            
            // Adjust device based on OS to be slightly realistic
            $device = 'desktop';
            if (in_array($os, ['iOS', 'Android'])) {
                $device = 'mobile';
            }

            $date = Carbon::now()->subDays(rand(0, 30))->subMinutes(rand(0, 1440));

            LinkClick::create([
                'link_id'    => $link->id,
                'ip_address' => rand(1,255) . '.' . rand(1,255) . '.' . rand(1,255) . '.' . rand(1,255),
                'user_agent' => 'Seeder-Agent',
                'referrer'   => (rand(1, 10) > 7) ? null : $referrers[array_rand($referrers)],
                'country'    => (rand(1, 10) > 9) ? null : $country['name'],
                'city'       => (rand(1, 10) > 9) ? null : $city,
                'os'         => $os,
                'browser'    => $browsers[array_rand($browsers)],
                'device'     => $device,
                'created_at' => $date,
            ]);
        }

        // Update click counts on the links table
        foreach ($links as $link) {
            $link->update(['click_count' => LinkClick::where('link_id', $link->id)->count()]);
        }

        echo "Analytics seeding complete!\n";
    }
}
