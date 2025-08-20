<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloWroldController extends Controller
{
    public function hello2()
    {
        return 'Hello World';
    }

    public function hello22($name, Request $request)
    {
        return response()->json([
            'message' => 'Hello ' . $name,
            'Request' => $request->all()
        ]);
    }
}
