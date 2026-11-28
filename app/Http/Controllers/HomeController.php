<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $foodCount = Food::count();
        $categoryCount = Category::count();

        return view('home', compact('foodCount', 'categoryCount'));
    }
}
