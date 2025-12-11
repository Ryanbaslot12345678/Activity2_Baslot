<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GreetingService;
use App\Services\InfoService;
use App\Services\MathService;

class ComponentDemoController extends Controller
{
    public function index(
        GreetingService $greet,
        MathService $math,
        InfoService $info

    ) {
        return [
            "info" => $info->getSystemInfo(),
            "greeting" => $greet->greet("student"),
            "sum" => $math->add(10, 20)
        ];
    }
}
