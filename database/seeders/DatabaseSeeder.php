<?php

namespace Database\Seeders;

use App\Enums\Priority;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $website = Project::create(['name' => 'Company website', 'description' => 'Relaunch of the public site']);
        $website->tasks()->createMany([
            ['title' => 'Write the home page copy', 'priority' => Priority::High, 'due_date' => now()->addDays(3)],
            ['title' => 'Pick the color palette', 'priority' => Priority::Normal, 'done' => true],
            ['title' => 'Set up the contact form', 'priority' => Priority::Normal, 'due_date' => now()->addWeek()],
        ]);

        $app = Project::create(['name' => 'Mobile app', 'description' => 'First version of the iOS and Android app']);
        $app->tasks()->createMany([
            ['title' => 'Design the login screen', 'priority' => Priority::High, 'due_date' => now()->addDays(5)],
            ['title' => 'Choose a push notification service', 'priority' => Priority::Low],
        ]);
    }
}
