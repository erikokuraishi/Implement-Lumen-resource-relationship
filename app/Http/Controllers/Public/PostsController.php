<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    // GET /public/posts  (tanpa login) - post + user (relationship)
    public function index(Request $request)
    {
        $posts = Post::with('user:id,name')
            ->where('status', 'published')
            ->OrderBy("id", "DESC")->paginate(10)->toArray();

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

    // GET /public/post/{id}  (tanpa login) - post + user + comments(+user)
    public function show($id)
    {
        $post = Post::with([
            // field id harus disertakan, karena merupakan foreign key
            'user' => function ($query) {
                $query->select('id', 'name');
            },
            'comments.user:id,name',
        ])->where('status', 'published')->find($id);

        if (!$post) {
            abort(404);
        }

        return response()->json($post, 200);
    }

    // GET /public/post/{id}/comments  (tanpa login) - list comment + object user
    public function comments($id)
    {
        $post = Post::where('status', 'published')->find($id);

        if (!$post) {
            abort(404);
        }

        $comments = Comment::with('user:id,name')
            ->where('post_id', $id)
            ->OrderBy('id', 'DESC')
            ->get();

        return response()->json([
            'post_id'     => (int) $id,
            'total_count' => $comments->count(),
            'data'        => $comments,
        ], 200);
    }

    // POST /public/posts  (comment dari tamu, tanpa login)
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

        return response()->json($comment, 201);
    }

    // GET /public/user/{id}  - user + profile + posts (relationship Profile, User, Post)
    public function user($id)
    {
        $user = \App\Models\User::select('id', 'name')
            ->with([
                'profile',
                'posts' => function ($query) {
                    $query->where('status', 'published')->OrderBy('id', 'DESC');
                },
            ])->find($id);

        if (!$user) {
            abort(404);
        }

        return response()->json($user, 200);
    }
}
