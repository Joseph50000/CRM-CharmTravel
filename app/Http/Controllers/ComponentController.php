<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComponentController extends Controller
{
    public function kanban()
    {
        return view('layouts.components.kanban');
    }
    
    public function gallery()
    {
        return view('layouts.components.gallery');
    }
}
