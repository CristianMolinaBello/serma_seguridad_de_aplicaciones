<?php

namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
class TaskViewController extends Controller
{
    public function index()
    {   return view('tasks.index');  }
    public function create()
    {   return view('tasks.create');  }
    public function edit($id)
    {   return view('tasks.edit', compact('id'));  }
}