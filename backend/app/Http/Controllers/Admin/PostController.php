<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\PostExport;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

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

    public function export()
    {
        $userName = Auth::user()->name;
        $date = Carbon::now();
        return Excel::download(new PostExport($userName, $date), 'posts.xlsx');
    }
}
