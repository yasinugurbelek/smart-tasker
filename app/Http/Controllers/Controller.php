<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Smart Tasker API",
    version: "1.0.0",
    description: "Smart Tasker API Documentation"
)]
#[OA\Server(url: 'http://localhost:8000', description: 'Local Server')]
abstract class Controller
{
    public function test() {}
}
