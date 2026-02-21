<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function listAll()
    {
        return User::all();
    }

    public function getUsersById(Request $request) 
    {
        return User::getUsersById($request->users_id);
    }
}
