<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Menu;


class MenuController extends Controller
{
    public function index() {
        $data['type_menu'] = 'menu';
        $data['menus'] = Menu::all();
        $data['categories'] = Category::all();

        return view('Page.Employee.Menu.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $menu_img = time().'.'.$request->image->extension();
        $request->image->move(public_path('menuimg'), $menu_img);

        Menu::create([
            'category_id' => $request->category,
            'image' => $menu_img,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => 0
        ]);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $menu = Menu::where('id', $request->id)->first();

        if ($request->hasFile('image')) {
            $menu_img = time().'.'.$request->image->extension();
            $request->image->move(public_path('menuimg'), $menu_img);
        } else {
            $menu_img = $menu->image;
        }

        Menu::where('id', $request->id)->update([
            'category_id' => $request->category,
            'image' => $menu_img,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Menu berhasil diperbarui!');
    }

    public function stock(Request $request) {

        $menu = Menu::where('id', $request->id)->first();

        Menu::where('id', $request->id)->update([
            'stock' => $request->stock + $menu->stock
        ]);

        return redirect()->back()->with('success', 'Stok menu berhasil diperbarui!');
    }

    public function destroy($id) {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect('/menu')->with('success', 'Menu berhasil dihapus.');
    }
}
