<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Storage;

class PostController extends Controller
{

    public function search(Request $request)
    {
        $search = $request->validate([
            'search' => 'nullable|string|max:255',
        ])['search'] ?? null;
        if ($search != null) {
            $posts = Post::where('title', 'like', "%{$search}%")->orwhere('content', 'like', "%{$search}%")->get();
        } else {
            return redirect()->route('posts.index');
        }

        return view('posts.search', compact('posts'));
    }

    /**
     * Display all posts.
     */
    public function index(Request $request)
    {
        // $posts = Post::paginate(9); // Paginate with 9 posts per page
        $posts = Post::all();

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|mimes:png,jpg,jpeg|max:3000',
        ]);

        $path = $request->file('image')->store('uploads', 'public');

        $post = Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $path,
        ]);
        return redirect()->route('posts.show', $post);
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, Post $post)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:3000',
        ]);

        $post->title = $validated['title'];
        $post->content = $validated['content'];

        if ($request->hasFile('image')) {

            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $path = $request->file('image')->store('uploads', 'public');
            $post->image = $path;
        }

        $post->save();
        return redirect()->route('posts.show', $post);
    }

    /**
     * Delete the specified post from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        return redirect()->route('posts.index');
    }
}
