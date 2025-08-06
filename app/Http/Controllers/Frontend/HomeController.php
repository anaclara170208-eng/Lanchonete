<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use App\Models\Settings;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Settings::first();
        $categories = Category::where('status', true)->with(['products' => function($query) {
            $query->where('status', true);
        }])->get();
        
        return view('frontend.home', compact('categories', 'settings'));
    }
}
