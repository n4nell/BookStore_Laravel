<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', ['categories' => Category::withCount('books')->get()]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required']));

        return back();
    }

    public function update(Category $category, Request $request)
    {
        $category->update($request->validate(['name' => 'required']));

        return back();
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back();
    }
}
