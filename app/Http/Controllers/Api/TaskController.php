<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Carbon\Carbon;
use OpenApi\Attributes as OA;

class TaskController extends Controller
{
    #[OA\Get(
        path: "/api/tasks",
        summary: "List all tasks",
        tags: ["Tasks"],
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function index()
    {
        return response()->json(Task::all());
    }

    #[OA\Post(
        path: "/api/tasks",
        summary: "Create a new task",
        tags: ["Tasks"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "command"],
                properties: [
                    new OA\Property(property: "title", type: "string", example: "Database Backup"),
                    new OA\Property(property: "command", type: "string", example: "php artisan backup:run"),
                    new OA\Property(property: "frequency", type: "string", example: "daily"),
                    new OA\Property(property: "schedule_expression", type: "string", example: "0 0 * * *")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Task Created"),
            new OA\Response(response: 422, description: "Validation Error")
        ]
    )]
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'command' => 'required|string',
            'frequency' => 'nullable|string',
            'schedule_expression' => 'nullable|string',
        ]);

        $task = Task::create($data);

        return response()->json($task, 201);
    }

    public function show(Task $task)
    {
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'command' => 'sometimes|required|string',
            'frequency' => 'nullable|string',
            'schedule_expression' => 'nullable|string',
        ]);

        $task->update($data);

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(null, 204);
    }

    #[OA\Post(
        path: "/api/tasks/{task}/run",
        summary: "Run task manually",
        tags: ["Tasks"],
        parameters: [
            new OA\Parameter(name: "task", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(
                response: 200, 
                description: "Execution Successful",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "exitCode", type: "integer", example: 0),
                        new OA\Property(property: "output", type: "string"),
                        new OA\Property(property: "errorOutput", type: "string")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Task Not Found")
        ]
    )]
    public function run(Task $task)
    {
        $process = Process::fromShellCommandline($task->command);
        $process->setTimeout(300); // seconds
        $process->run();

        $task->update(['last_run_at' => Carbon::now()]);

        return response()->json([
            'exitCode' => $process->getExitCode(),
            'output' => $process->getOutput(),
            'errorOutput' => $process->getErrorOutput(),
        ]);
    }
}
