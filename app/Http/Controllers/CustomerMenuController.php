<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;

class CustomerMenuController extends Controller
{
    public function index()
    {
        $query = Menu::with('category');

        if (request('category')) {
            $query->where('category_id', request('category'));
        }

        if (request('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        $data['menus'] = $query->get();
        $data['categories'] = Category::all();

        return view('Page.Customer.menu', $data);
    }
}
