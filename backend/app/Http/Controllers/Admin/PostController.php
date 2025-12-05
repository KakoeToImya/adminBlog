<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        $posts = Post::with('user')->latest()->get();
        return response()->json($posts);
    }

    public function destroy($id){
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->json(['message'=>'пост удален']);

    }

    public function stats(){
        return response()->json([
            'posts'=>Post::count(),
            'users'=>User::count(),
        ]);
    }
}
