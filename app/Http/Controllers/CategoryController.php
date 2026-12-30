<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CategoryResource::collection(Category::where('is_active', true)->orderBy('name', 'asc')->get());
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return $category->is_active ?
        CategoryResource::make($category) :
         response()->json([
             'message' => 'Category is not found',
         ], 404);
    }
}
