<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use App\Exports\PostExport;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class PostController extends Controller
{

    public function __construct(public PostRepository $postRepository, public UserRepository $userRepository)
    {
        $this->postRepository = $postRepository;
        $this->userRepository = $userRepository;
    }

    public function index(){

        $posts = Cache::rememberForever('posts:list', function () {
            return $this->postRepository->withUser();
        });
        return response()->json($posts);
    }

    public function destroy($id){
        $post = $this->postRepository->getById($id);
        $post->delete();
        Cache::forget('posts_list');
        return response()->json(['message'=>'пост удален']);

    }

    public function stats(){
        return response()->json([
            'posts'=>$this->postRepository->postsCount(),
            'users'=>$this->userRepository->usersCount(),
        ]);
    }

    public function export()
    {
        $userName = Auth::user()->name;
        $date = Carbon::now();
        $posts = $this->postRepository->getAll();
        return Excel::download(new PostExport($userName, $date,$posts), 'posts.xlsx');
    }
}
