<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display all posts.
     */
    public function index(Request $request)
    {
        // $posts = Post::paginate(4); // Paginate with 4 posts per page
        $search = $request['search'] ?? '';
        if ($search != null) {
            $posts = Post::where('title', 'like', "%{$search}%")->orwhere('content', 'like', "%{$search}%")->get();
        } else {
            $posts = Post::all();
        }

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
        $post = Post::create($request->all());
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
        $post->update($request->all());
        return redirect()->route('posts.show', $post);
    }

    /**
     * Delete the specified post from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }
}
