<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Like;

class PostController extends Controller
{         // Get all posts with user and comments
   public function index()
{
    $posts = Post::with(['user', 'comments.user'])->withCount(['likes', 'comments']) ->latest()->get();

    return response()->json([
        'success' => true,
        'message' => 'Posts retrieved successfully',
        'data' => $posts
    ], 200);
}

     // Get single post with comments and user info
     
public function getSinglePostWithComments($id)
{

    $post = Post::with(['user', 'comments.user'])
                ->withCount(['likes', 'comments'])
                ->find($id); 

  
    if (!$post) {
        return response()->json(['message' => 'Post not found'], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $post
    ], 200);
}

    // CREATE POST
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'photo'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('posts_photos', 'public');
        } else {
            $photoPath = null;
        }

        $post = Post::create([
            'user_id' => Auth::id(), 
            'content' => $request->content,
            'photo'   => $photoPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => $post->load(['user', 'comments']) 
        ], 201);
    }




        //Update post
    public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);

    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('posts_photos', 'public');
        $post->photo = $path; 
    }

    $post->content = $request->input('content');    
    $post->save();

    return response()->json([
        'message' => 'Updated successfully',
        'post' => $post
    ]);
}


        //Delete post
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->photo) {
        Storage::disk('public')->delete($post->photo);
    }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully',
            'data' => null
        ], 200);
    }


    // Get posts of the authenticated user
    public function userPosts()
{
    $posts = Post::where('user_id', Auth::id())->latest()->get();

    return response()->json([
        'success' => true,
        'message' => 'User posts retrieved successfully',
        'data' => $posts->load(['user', 'comments.user'])
    ], 200);
}


 public function toggleLike($postId)
{
    $userId = Auth::id();
    
    //  نتأكد إن البوست موجود أصلاً
    $post = Post::find($postId);
    if (!$post) {
        return response()->json(['message' => 'Post not found'], 404);
    }

    // هل اليوزر عامل لايك للبوست ده قبل كدة
    $existingLike = Like::where('user_id', $userId)->where('post_id', $postId)->first();

    if ($existingLike) {
        //     (unlike)
        $existingLike->delete();
        return response()->json([
            'success' => true,
            'message' => 'تم حذف الإعجاب',
            'liked' => false
        ], 200);
    } else {
        //     (like)
        Like::create([
            'user_id' => $userId,
            'post_id' => $postId
        ]);
        return response()->json([
            'success' => true,
            'message' => 'تم اللايك بنجاح',
            'liked' => true
        ], 201);
    }
}














}
