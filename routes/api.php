<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\TodoController;

Route::get('/listall'         , [UsersController::class, 'listAll'     ])->name('users.listall');
Route::get('/users/{users_id}', [UsersController::class, 'getUsersById'])->name('users.byid');

Route::post('/todoadd'      , [TodoController::class , 'add'      ])->name('todo.add');
Route::get ('/todolist'     , [TodoController::class , 'list'     ])->name('todo.list');
Route::post('/todocompleted', [TodoController::class , 'completed'])->name('todo.completed');
Route::post('/tododeleted'  , [TodoController::class , 'deleted'  ])->name('todo.deleted');

