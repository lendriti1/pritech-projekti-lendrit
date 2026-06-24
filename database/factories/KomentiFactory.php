<?php

namespace Database\Factories;

use App\Models\Issue;
use Illuminate\Database\Eloquent\Factories\Factory;

class KomentiFactory extends Factory
{
    public function definition(): array
    {
        $comments = [
            'I can reproduce this on staging. Looking into it now.',
            'Looks good to me, approved.',
            'Can you provide the exact steps to reproduce this?',
            'This should be fixed in the latest deploy, please verify.',
            'Assigning this to the backend team for review.',
            'Still happening after the latest patch, reopening.',
            'Tested on my end and it works as expected now.',
            'We need more context before prioritizing this.',
            'This is a duplicate of an earlier reported issue.',
            'Pushed a fix, waiting on QA confirmation.',
        ];

        return [
            'issue_id' => Issue::factory(),
            'author_name' => fake()->name(),
            'body' => fake()->randomElement($comments),
        ];
    }
}