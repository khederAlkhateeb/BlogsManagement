<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::select('id', 'title', 'content', 'image')->get();
        $categories = Category::select('id', 'name')->get();
        return view('blogCrud.index', compact(['blogs', 'categories']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::select('id', 'name')->get();
        return view('/blogCrud.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogRequest $request)
    {
        try{
            $data = $request->validated();
            if ($request->hasFile('image'))
                $data['image'] = $request->file('image')->store('blogs', 'public');
            $blog = Blog::create($data);
            $blog->categories()->attach($request->input('categories', []));
            return redirect()->route('blogs.index')->with('success', 'Blog was Created...! ');
        }catch(UniqueConstraintViolationException $e){//if you add an added blog...
            return redirect()->route('blogs.index')->with('delete', 'This Blog Already exists...! ');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //This was an old try...

        // $goBackButton = null;
        // $previousUrl = url()->previous();
        // if($previousUrl == 'http://127.0.0.1:8000/blogs')
        //     $goBackButton = 'blog';
        // else if($previousUrl == 'http://127.0.0.1:8000/filter')
        //     $goBackButton = 'filter';

        return view('blogCrud.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $categories = Category::select('id', 'name')->get();
        return view('blogCrud.update', compact(['blog', 'categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        try{
            $data = $request->validated();
            if ($request->hasFile('image')) {
                Storage::disk('public')->delete($blog->image);//delete the old img FIRST...
                $data['image'] = $request->file('image')->store('blogs', 'public');//then upload the new one...
            }
            $blog->update([
                'title' => $data['title'] ?? $blog->title,
                'content' => $data['content'] ?? $blog->content,
                'image' => $data['image'] ?? $blog->image,
            ]);
            $blog->categories()->sync($request->input('categories', []));
            return redirect()->route('blogs.index')->with('success', 'Blog was Updated...! ');
        }catch(UniqueConstraintViolationException $e){
            return redirect()->route('blogs.index')->with('delete', 'This Blog Already exists...! ');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {

        $blog->delete();
        return redirect()->route('blogs.index')->with('delete', 'Blog was Deleted...! ');
    }
    /**
     * view the trash page
     * @return \Illuminate\Contracts\View\View
     */
    public function trash()
    {
        // getting the trashed items...
        $blogTrash = Blog::onlyTrashed()->get();
        $categoryTrash = Category::onlyTrashed()->get();
        $goBackButton = 'blog';// determine the sorce bage...
        return view('/trash', compact(['blogTrash', 'categoryTrash', 'goBackButton']));
    }
    /**
     * restoring a deleted blog...
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore($id)
    {
        Blog::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('blogTrash')->with('restore', 'Blog was Restored...! ');
    }
    /**
     * forceDelete for the blog
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceDelete($id)
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        if ($blog->image)
            Storage::disk('public')->delete($blog->image);//delete the img if exists...
        // detach with other table BEFOR forcedelete method...
        $blog->categories()->detach();
        $blog->users()->detach();
        $blog->forceDelete();
        return redirect()->route('blogTrash')->with('delete', 'Blog was Deleted...! ');
    }
    /**
     * filtering the blogs...
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function filter(Request $request)
    {
        // a simple way to filter...
        if ($request->filter == 'All') {
            $blogs = Blog::select('id', 'title', 'content', 'image')->get();
        } else {
            $category = Category::findOrFail($request->filter);
            $blogs = $category->blogs()->get();
        }

        $categories = Category::select('id', 'name')->get();
        $goBackButton = 'blog';
        return view('filter', compact(['blogs', 'categories', 'goBackButton']));
    }
    /**
     * adding a blog to the favorites...
     * @param Blog $blog
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addToFavorite(Blog $blog)
    {
        $user = Auth::user();
        // dont add an added one to the favorites...
        if (!$user->blogs()->where('blog_id', $blog->id)->exists()) {
            $user->blogs()->attach($blog->id);
        }

        return back()->with('success', 'Done...!');
    }
    /**
     * remove a blog from the favorites...
     * @param Blog $blog
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeFromFavorite(Blog $blog)
    {
        $user = Auth::user();

        if ($user->blogs()->where('blog_id', $blog->id)->exists()) {
            $user->blogs()->detach($blog->id);
        }

        return back()->with('delete', 'Removed...!');
    }
    /**
     * view favorites page
     * @return \Illuminate\Contracts\View\View
     */
    public function favorites()
    {
        $user = Auth::user();
        $favs = $user -> blogs()->get();
        return view('favorites',compact('favs'));
    }
}
