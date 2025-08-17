<?php

namespace App\Http\Controllers;

use App\Services\BlocksRegistry;

class BlocksController extends Controller
{
    public function index()
    {
        return response()->json(BlocksRegistry::all());
    }
}
