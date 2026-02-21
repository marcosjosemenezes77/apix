<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function add(Request $request)
    {
        Todo::updateOrCreate(
            [
                "id" => $request->id
            ],
            [
                "name" => $request->name,
                "completed" => $request->completed,
                'datetime' => $request->datetime,
                "created_at" => now(),
                "updated_at" => now()
            ]
        );

        return response(201);
    }   

    public function list()
    {
        return Todo::list();
    }

    public function completed(Request $request)
    {
        $datetime = $request->datetime;
        if ($datetime != null) {
            $datetime = substr($datetime,6,4) . '-' . substr($datetime,3,2) . '-' . substr($datetime,0,2) . ' ' . substr($datetime,11,5) . ':00';
        }

        Todo::completed($request->task_id, $datetime);

        return response(200);
    }

    public function deleted(Request $request)
    {
        return Todo::deleted($request->task_id);
    }
}
