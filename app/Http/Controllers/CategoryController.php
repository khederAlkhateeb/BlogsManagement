<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::select('id','name')->get();
        return view('categoryCrud.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/categoryCrud.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        try{
            Category::create($request->validated());
            return redirect()->route('categories.index')->with('success','Category was Created...! ');
        }catch(UniqueConstraintViolationException $e){//if you add an added category...
            return redirect()->route('categories.index')->with('delete','This Category Already exists...! ');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('categoryCrud.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categoryCrud.update', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        try{
            $data = $request -> validated();
            $category->update([
                'name' => $data['name'] ?? $category['name']
            ]);
            return redirect()->route('categories.index')->with('success','Category was Updated...! ');
        }catch(UniqueConstraintViolationException $e){
            return redirect()->route('categories.index')->with('delete','This Category Already exists...! ');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('delete','Blog was Deleted...! ');
    }
    /**
     * view the trash page
     * @return \Illuminate\Contracts\View\View
     */
    public function trash(){
        $blogTrash = Blog::onlyTrashed()->get();
        $categoryTrash = Category::onlyTrashed()->get();
        $goBackButton = 'category';
        return view('/trash',compact(['blogTrash','categoryTrash','goBackButton']));
    }
    /**
     * restoring a deleted category...
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore($id){
        Category::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('categoryTrash')->with('restore','Category was Restored...! ');
    }
    /**
     * forceDelete for the category...
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceDelete($id){
        $category = Category::withTrashed()->findOrFail($id);
        $category -> blogs() -> detach();
        $category->forceDelete();
        return redirect()->route('categoryTrash')->with('delete','Category was Deleted...! ');
    }
}
