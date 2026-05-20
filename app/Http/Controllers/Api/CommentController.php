<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
   public function store(Request $request , Post $post)
{
    $request->validate([
        'content' => 'required|string',
        'photo'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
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
        'message' => ' comment added successfully',
        'comment' =>$comment->load('user')
    ], 201);
}


public function destroy($id)
{

    $comment = Comment::find($id);

 
    $comment->delete();

    return response()->json([
        'message' => ' comment deleted successfully'
    ], 200);
}





}
