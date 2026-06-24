<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjektiFactory extends Factory
{
    public function definition(): array
    {
        $projects = [
            ['name' => 'Customer Portal Redesign', 'description' => 'Revamp the customer-facing portal with a modern UI, improved navigation, and faster load times.'],
            ['name' => 'Mobile App API Integration', 'description' => 'Build and integrate REST APIs to support the new iOS and Android mobile applications.'],
            ['name' => 'Internal HR Dashboard', 'description' => 'Develop an internal dashboard for HR to manage employee records, leave requests, and payroll data.'],
            ['name' => 'E-commerce Checkout Flow', 'description' => 'Optimize the checkout process to reduce cart abandonment and support multiple payment methods.'],
            ['name' => 'Payment Gateway Migration', 'description' => 'Migrate from the legacy payment provider to a new gateway with better fraud protection.'],
            ['name' => 'Inventory Management System', 'description' => 'Build a system to track stock levels, supplier orders, and warehouse transfers in real time.'],
            ['name' => 'Marketing Analytics Platform', 'description' => 'Create a reporting platform to track campaign performance across email, social, and paid ads.'],
            ['name' => 'Support Ticketing Tool', 'description' => 'Implement an internal tool for the support team to track, prioritize, and resolve customer tickets.'],
        ];

        $project = fake()->unique()->randomElement($projects);

        return [
            'name' => $project['name'],
            'description' => $project['description'],
            'start_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'deadline' => fake()->dateTimeBetween('now', '+3 months'),
        ];
    }
}