<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Resources\PostResource;

class PostController extends Controller
{


public function index(Request $request)
{
    $query = Post::with(['user', 'comments.user', 'likes']);

    // Search by title
    if ($request->has('search')) {
        $query->where('title', 'like', '%'.$request->search.'%');
    }

    // Pagination 10 per page
    $posts = $query->orderBy('created_at', 'desc')->paginate(2);

    return PostResource::collection($posts);
}

public function store(Request $request) {
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'title' => 'required',
        'content' => 'required'
    ]);

    return Post::create($validated);
}

}
