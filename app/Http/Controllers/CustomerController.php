<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }

    public function create()
    {
        return view('customers.create');
    }

    public function edit(string $id)
    {
        return view('customers.edit');
    }

    public function show(string $id)
    {
        return view('customers.show');
    }
}
