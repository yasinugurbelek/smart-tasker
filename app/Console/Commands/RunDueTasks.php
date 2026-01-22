<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use Symfony\Component\Process\Process;
use Carbon\Carbon;

class RunDueTasks extends Command
{
    protected $signature = 'tasks:run-due';
    protected $description = 'Run tasks that are due according to their schedule';

    public function handle()
    {
        $this->info('Looking for due tasks...');
        $tasks = Task::where('frequency', '!=', 'manual')->get();

        foreach ($tasks as $task) { 
            $this->info('Running: ' . $task->title);
            $process = Process::fromShellCommandline($task->command);
            $process->setTimeout(300);
            $process->run();

            $task->update(['last_run_at' => Carbon::now()]);
            $this->info('Finished: '.$task->title.' Exit: '.$process->getExitCode());
        }

        return 0;
    }
}
