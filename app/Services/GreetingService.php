<?php

namespace App\Services;

class GreetingService {
    public function greet($name) {
        return "hello, $name! Welcome to the system.";
    }
}