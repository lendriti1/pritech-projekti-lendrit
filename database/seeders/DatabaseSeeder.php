<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\Komenti;
use App\Models\Projekti;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'user',
            'status' => 'approved',
        ]);

        $users = User::factory(3)->create([
            'role' => 'user',
            'status' => 'approved',
        ]);

        User::factory(2)->create([
            'role' => 'user',
            'status' => 'pending',
        ]);

        $users->push($testUser);

        Tag::factory(10)->create();

        Projekti::factory(5)->create()->each(function (Projekti $projekti) use ($users, $admin) {
            $projekti->update(['user_id' => $admin->id]);
            $projekti->anetaret()->attach($users->random(rand(2, 3))->pluck('id'));

            Issue::factory(rand(3, 8))->create(['project_id' => $projekti->id])
                ->each(function (Issue $issue) use ($users) {
                    Komenti::factory(rand(0, 4))->create(['issue_id' => $issue->id]);

                    $issue->tags()->attach(
                        Tag::inRandomOrder()->take(rand(1, 3))->pluck('id')
                    );

                    $issue->anetaret()->attach(
                        $users->random(rand(1, 2))->pluck('id')
                    );
                });
        });
    }
}