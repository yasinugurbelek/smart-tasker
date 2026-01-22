<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Task;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task()
    {
        $response = $this->postJson('/api/v1/tasks', [
            'title' => 'List files',
            'command' => 'echo hello',
            'frequency' => 'manual'
        ]);

        $response->assertStatus(201)->assertJsonFragment(['title' => 'List files']);
        $this->assertDatabaseHas('tasks', ['title' => 'List files']);
    }

    public function test_can_run_task_via_api()
    {
        $task = Task::create([ 'title' => 'Echo', 'command' => 'echo test', 'frequency' => 'manual' ]);

        $response = $this->postJson('/api/v1/tasks/'.$task->id.'/run');

        $response->assertStatus(200)->assertJsonStructure(['exitCode','output','errorOutput']);

        $this->assertNotNull($task->fresh()->last_run_at);
    }
}
