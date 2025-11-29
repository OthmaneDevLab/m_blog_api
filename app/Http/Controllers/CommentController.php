<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Resources\CommentResource;

class CommentController extends Controller
{



public function store(Request $request, $postId)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'content' => 'required'
    ]);

    $validated['post_id'] = $postId;

    $comment = Comment::create($validated);

    // تحميل العلاقات لتنسيق JSON
    $comment->load('user', 'likes');

    return new CommentResource($comment);


}
}
