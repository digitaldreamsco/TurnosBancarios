<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Branch;

class DisplayController extends Controller
{
    public function screen()
    {
        $branches = Branch::where('active', true)->orderBy('name')->get();
        return view('display.screen', compact('branches'));
    }
}
