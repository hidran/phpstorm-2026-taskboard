<?php

use App\Models\Project;
use App\Models\Task;

use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

it('lists projects with their task count', function () {
    Project::factory()->has(Task::factory()->count(2))->create(['name' => 'Alpha']);

    getJson('/api/projects')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Alpha')
        ->assertJsonPath('data.0.tasks_count', 2);
});

it('lists projects with their done task count', function () {
    Project::factory()
        ->has(Task::factory()->count(2))
        ->has(Task::factory()->count(3)->done())
        ->create();

    getJson('/api/projects')
        ->assertOk()
        ->assertJsonPath('data.0.tasks_count', 5)
        ->assertJsonPath('data.0.done_tasks_count', 3);
});

it('creates a project', function () {
    postJson('/api/projects', ['name' => 'Beta'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Beta');
});

it('requires a project name', function () {
    postJson('/api/projects', [])->assertUnprocessable()->assertJsonValidationErrors('name');
});

it('shows a project with its tasks', function () {
    $project = Project::factory()->has(Task::factory()->count(3))->create();

    getJson("/api/projects/{$project->id}")->assertOk()->assertJsonCount(3, 'data.tasks');
});

it('deletes a project', function () {
    $project = Project::factory()->create();

    deleteJson("/api/projects/{$project->id}")->assertNoContent();
    expect(Project::count())->toBe(0);
});
