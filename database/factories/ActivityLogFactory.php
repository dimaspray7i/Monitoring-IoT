<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityLogFactory extends Factory
{
    public function definition(): array
    {
        $activities = [
            ['activity' => 'login',          'description' => 'User berhasil login ke sistem'],
            ['activity' => 'logout',         'description' => 'User keluar dari sistem'],
            ['activity' => 'control_relay',  'description' => 'Toggle relay %s menjadi %s'],
            ['activity' => 'update_device',  'description' => 'Memperbarui informasi device %s'],
            ['activity' => 'add_device',     'description' => 'Menambahkan device baru: %s'],
            ['activity' => 'delete_device',  'description' => 'Menghapus device: %s'],
            ['activity' => 'resolve_alert',  'description' => 'Menyelesaikan alert #%d'],
            ['activity' => 'add_sensor',     'description' => 'Menambahkan sensor baru: %s'],
            ['activity' => 'view_dashboard', 'description' => 'Mengakses dashboard utama'],
        ];

        $selected = $this->faker->randomElement($activities);

        return [
            'user_id'       => User::factory(),
            'activity'      => $selected['activity'],
            'description'   => sprintf($selected['description'],
                $this->faker->word(),
                $this->faker->randomElement(['on', 'off'])
            ),
            'ip_address'    => $this->faker->localIpv4(),
            'user_agent'    => $this->faker->userAgent(),
            'metadata'      => json_encode(['timestamp' => now()->toISOString()]),
            'activity_time' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
