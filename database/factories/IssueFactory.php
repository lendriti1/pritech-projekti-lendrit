<?php

namespace Database\Factories;

use App\Models\Projekti;
use Illuminate\Database\Eloquent\Factories\Factory;

class IssueFactory extends Factory
{
    public function definition(): array
    {
        $issues = [
            ['title' => 'Login page throws 500 error on Safari', 'description' => 'Users report a server error when attempting to log in using Safari on macOS. Chrome and Firefox work fine.'],
            ['title' => 'Add pagination to user list', 'description' => 'The admin user list loads all records at once, causing slow page loads for large datasets. Add server-side pagination.'],
            ['title' => 'Fix memory leak in background worker', 'description' => 'The queue worker process gradually consumes more memory over time and eventually crashes after a few hours of uptime.'],
            ['title' => 'Improve mobile responsiveness on dashboard', 'description' => 'Dashboard widgets overlap on screens narrower than 768px. Needs a responsive layout fix.'],
            ['title' => 'Email notifications not sending', 'description' => 'Password reset emails are not being delivered to users. SMTP logs show no errors.'],
            ['title' => 'Implement dark mode toggle', 'description' => 'Add a dark mode option that persists across sessions using a user preference setting.'],
            ['title' => 'Database query timeout on reports page', 'description' => 'The monthly report query times out for accounts with more than 10,000 transactions.'],
            ['title' => 'Update API documentation for v2 endpoints', 'description' => 'The public API docs are still referencing deprecated v1 endpoints and need to be updated.'],
            ['title' => 'Fix broken image uploads on profile page', 'description' => 'Users are unable to upload profile pictures larger than 2MB; the request silently fails.'],
            ['title' => 'Add export to CSV for transactions', 'description' => 'Finance team needs the ability to export transaction history as a CSV file for reconciliation.'],
            ['title' => 'Resolve duplicate entries in search results', 'description' => 'Search results occasionally show the same record twice due to a join issue in the query.'],
            ['title' => 'Improve form validation error messages', 'description' => 'Current validation messages are too generic; users need clearer guidance on what went wrong.'],
        ];

        $issue = fake()->randomElement($issues);

        return [
            'project_id' => Projekti::factory(),
            'title' => $issue['title'],
            'description' => $issue['description'],
            'status' => fake()->randomElement(['open', 'in_progress', 'closed']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'due_date' => fake()->boolean(70) ? fake()->dateTimeBetween('now', '+1 month') : null,
        ];
    }
}