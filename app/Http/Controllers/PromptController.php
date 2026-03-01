<?php

namespace App\Http\Controllers;

class PromptController extends Controller {
    public function index($command) {
        return $command;
    }
}
