<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller; 
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{

    public function store(Request $request, $post_id)
    {
        $post = Post::find($post_id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $request->validate([
            'content' => 'required_without:photo|nullable|string',
            'photo'   => 'required_without:content|nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('comments_photos', 'public');
        }

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $post->id, 
            'content' => $request->input('content'),
            'photo'   => $photoPath, 
        ]);

        return response()->json([
            'message' => 'comment added successfully',
            'comment' => $comment->load('user')
        ], 201);
    }

    public function destroy($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $comment->delete();

        return response()->json([
            'message' => 'comment deleted successfully'
        ], 200);
    }
}