<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;

class LikeController extends Controller
{


public function likePost(Post $post, User $user)
 {
      $user = auth()->user(); // المستخدم لي داير login

    // واش دارت like قبل؟
    if ($post->likes()->where('user_id', $user->id)->exists()) {
        return response()->json(['message' => 'Already liked']);
    }

    // دير like
    $post->likes()->create([
        'user_id' => $user->id,
    ]);

    return response()->json(['message' => 'Post liked']);
}

public function likeComment(Comment $comment)
{
    $user = auth()->user(); // اللي داير login

    // واش داير like قبل؟
    if ($comment->likes()->where('user_id', $user->id)->exists()) {
        return response()->json(['message' => 'Already liked']);
    }

    // دير like جديد
    $comment->likes()->create([
        'user_id' => $user->id,
    ]);

    return response()->json(['message' => 'Comment liked']);
}

}
