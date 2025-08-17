<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $req)
    {
        $req->validate(['file' => 'required|image|max:2048']);
        $path = $req->file('file')->store('uploads', 'public');
        return ['url' => asset("storage/{$path}")];
    }
}

