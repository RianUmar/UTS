<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index');
    }

    public function create()
    {
        return view('orders.create');
    }

    public function edit(string $id)
    {
        return view('orders.edit');
    }

    public function show(string $id)
    {
        return view('orders.show');
    }
}
