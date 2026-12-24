<?php

use App\Models\Project;
use App\Models\Task;

use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

it('lists the tasks of a project', function () {
    $project = Project::factory()->has(Task::factory()->count(2))->create();
    Task::factory()->create();

    getJson("/api/projects/{$project->id}/tasks")->assertOk()->assertJsonCount(2, 'data');
});

it('adds a task with the normal priority by default', function () {
    $project = Project::factory()->create();

    postJson("/api/projects/{$project->id}/tasks", ['title' => 'Write tests'])
        ->assertCreated()
        ->assertJsonPath('data.title', 'Write tests')
        ->assertJsonPath('data.priority', 'normal')
        ->assertJsonPath('data.done', false);
});

it('rejects an unknown priority', function () {
    $project = Project::factory()->create();

    postJson("/api/projects/{$project->id}/tasks", ['title' => 'X', 'priority' => 'urgent'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('priority');
});

it('completes a task', function () {
    $task = Task::factory()->create();

    patchJson("/api/tasks/{$task->id}/complete")->assertOk()->assertJsonPath('data.done', true);
});
