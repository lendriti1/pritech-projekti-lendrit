<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    public function definition(): array
    {
        $tags = [
            ['name' => 'bug', 'color' => '#dc3545'],
            ['name' => 'feature', 'color' => '#0d6efd'],
            ['name' => 'enhancement', 'color' => '#6f42c1'],
            ['name' => 'urgent', 'color' => '#fd7e14'],
            ['name' => 'frontend', 'color' => '#20c997'],
            ['name' => 'backend', 'color' => '#198754'],
            ['name' => 'documentation', 'color' => '#6c757d'],
            ['name' => 'security', 'color' => '#212529'],
            ['name' => 'performance', 'color' => '#ffc107'],
            ['name' => 'ui-ux', 'color' => '#d63384'],
            ['name' => 'database', 'color' => '#0dcaf0'],
            ['name' => 'api', 'color' => '#6610f2'],
            ['name' => 'testing', 'color' => '#adb5bd'],
            ['name' => 'devops', 'color' => '#495057'],
        ];

        $tag = fake()->unique()->randomElement($tags);

        return [
            'name' => $tag['name'],
            'color' => $tag['color'],
        ];
    }
}