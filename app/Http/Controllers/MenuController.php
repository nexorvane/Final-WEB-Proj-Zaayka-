<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'slug']);
        $grouped = MenuItem::orderByDesc('is_available')
            ->orderByDesc('is_signature')
            ->orderBy('name')
            ->get()
            ->groupBy('category_id');

        return view('pages.menu', compact('categories', 'grouped'));
    }
}
