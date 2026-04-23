<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // 1. Show the feed (Filtered by Role)
    public function index()
    {
        // Admins see everything. Users see only visible posts.
        if (auth()->user()->is_admin) {
            $posts = Post::with('user')->latest()->get(); 
        } else {
            $posts = Post::with('user')->where('is_hidden', false)->latest()->get();
        }
        
        return view('posts.index', compact('posts'));
    }

    // 2. Save a new post
    public function store(Request $request)
    {
        // Strictly validate incoming data to prevent database corruption
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Create the post attached automatically to the logged-in user
        $request->user()->posts()->create($validated);

        // Redirect back to the feed
        return redirect()->route('home');
    }

    // 3. Delete a post
    public function destroy(Post $post)
    {
        // Security layer: Reject if not the author AND not an admin
        if (auth()->id() !== $post->user_id && !auth()->user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        $post->delete();
        return back();
    }

    // 4. Hide/Unhide a post (Admin Only)
    public function toggleHide(Post $post)
    {
        // Security layer: Reject if not an admin
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        // Flip the boolean value (true becomes false, false becomes true)
        $post->update(['is_hidden' => !$post->is_hidden]);
        return back();
    }

    // 5. Show the edit form (Author Only)
    public function edit(Post $post)
    {
        // Security layer: Reject if the user is not the author
        if (auth()->id() !== $post->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('posts.edit', compact('post'));
    }

    // 6. Save the edited post (Author Only)
    public function update(Request $request, Post $post)
    {
        // Security layer: Reject if the user is not the author
        if (auth()->id() !== $post->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // Validate the new data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Overwrite the database record
        $post->update($validated);

        // Send them back to the feed
        return redirect()->route('home');
    }

    // Unused Breeze defaults
    public function create() {}
    public function show(Post $post) {}
}