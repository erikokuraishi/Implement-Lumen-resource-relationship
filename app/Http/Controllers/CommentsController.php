<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    // POST /post/{id}/comments  (wajib login, semua role boleh)
    public function store(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        $validator = \Validator::make($request->all(), [
            'content' => 'required|min:3',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::user()->id,
            'name'    => Auth::user()->name,
            'content' => $request->input('content'),
        ]);

        // sertakan object user pada respons
        $comment->load('user:id,name');

        return response()->json($comment, 201);
    }

    // GET /post/{id}/comments  (wajib login) - list comment + object user
    public function index($id)
    {
        $post = Post::find($id);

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
}
