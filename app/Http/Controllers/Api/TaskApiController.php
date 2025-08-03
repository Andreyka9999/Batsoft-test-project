<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;

class TaskApiController extends Controller
{

    // Return the current user's tasks in JSON
    public function index()
    {
        
        return response()->json(Task::all());

    }
}
