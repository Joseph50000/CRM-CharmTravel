<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function addUser()
    {
        return view('pages.users.add');
    }

    public function listUser()
    {
        return view('pages.users.list');
    }

    public function gridUser()
    {
        return view('pages.users.grid');
    }

    public function showUser()
    {
        return view('pages.users.show');
    }
}
