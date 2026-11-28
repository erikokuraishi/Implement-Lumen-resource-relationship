<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    // GET /public/posts  (tanpa login)
    public function index()
    {
        $posts = Post::where('status', 'published')
            ->OrderBy("id", "DESC")->paginate(2)->toArray();

        $response = [
            "total_count" => $posts["total"],
            "limit"       => $posts["per_page"],
            "pagination"  => [
                "next_page"    => $posts["next_page_url"],
                "current_page" => $posts["current_page"]
            ],
            "data" => $posts["data"],
        ];

        return response()->json($response, 200);
    }

    // GET /public/post/{id}  (tanpa login)
    public function show($id)
    {
        $post = Post::where('status', 'published')->find($id);

        if (!$post) {
            abort(404);
        }

        return response()->json($post, 200);
    }

    // POST /public/posts  (reader memberi comment pada post tertentu)
    public function create(Request $request)
    {
        $input = $request->all();

        $validator = \Validator::make($input, [
            'post_id' => 'required|exists:posts,id',
            'name'    => 'required|min:3',
            'content' => 'required|min:3',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $comment = Comment::create([
            'post_id' => $input['post_id'],
            'name'    => $input['name'],
            'content' => $input['content'],
        ]);

        return response()->json($comment, 200);
    }
}
