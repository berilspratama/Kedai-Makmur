<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $data['type_menu'] = 'category';
        $data['categories'] = Category::withCount('menus')->get();


        return view('Page.Employee.Category.index', $data);
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect('/category')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request) {
        $request->validate([
            'name' => 'required',
        ]);

        $category = Category::where('id', $request->id)->first();

        Category::where('id', $request->id)->update([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id) {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/category')->with('success', 'Kategori berhasil dihapus.');
    }
}
