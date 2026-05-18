<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Load the main view
    public function index()
    {
        return view('posts');
    }

    // Fetch all posts for the AJAX table
    public function fetchPosts()
    {
        $posts = Post::latest()->get();
        return response()->json(['posts' => $posts]);
    }

    // Store a new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $post = Post::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully!',
            'post' => $post
        ]);
    }

    // Fetch a single post details for editing
    public function edit(Post $post)
    {
        return response()->json(['post' => $post]);
    }

    // Update an existing post
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $post->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully!',
            'post' => $post
        ]);
    }

    // Delete a post
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully!'
        ]);
    }
}
