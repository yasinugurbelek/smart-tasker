<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Task;

class TaskModelTest extends TestCase
{
    public function test_is_due_defaults()
    {
        $task = new Task(['frequency' => 'manual']);
        $this->assertFalse($task->isDue());
    }
}
