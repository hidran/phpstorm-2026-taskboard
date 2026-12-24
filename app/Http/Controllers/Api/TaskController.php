<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function index(Project $project): AnonymousResourceCollection
    {
        return TaskResource::collection($project->tasks()->orderBy('due_date')->get());
    }

    public function store(StoreTaskRequest $request, Project $project): TaskResource
    {
        $task = $project->tasks()->create($request->validated());

        return new TaskResource($task);
    }

    public function complete(Task $task): TaskResource
    {
        $task->update(['done' => true]);

        return new TaskResource($task);
    }
}
