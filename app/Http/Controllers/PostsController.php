<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostsController extends Controller
{
    private function unauthorized()
    {
        return response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'You are unauthorized'
        ], 403);
    }

    // GET /posts  (Read all)
    public function index(Request $request)
    {
        // authorization
        if (Gate::denies('read-post')) {
            return $this->unauthorized();
        }

        if (Auth::user()->role === 'admin') {
            // admin: semua post
            $posts = Post::with('user:id,name')->OrderBy("id", "DESC")->paginate(2)->toArray();
        } else {
            // editor: hanya post milik user yang login
            $posts = Post::with('user:id,name')->Where(['user_id' => Auth::user()->id])
                ->OrderBy("id", "DESC")->paginate(2)->toArray();
        }
        // authorization end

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

    // POST /posts  (Create) - Tantangan 1
    public function store(Request $request)
    {
        // authorization
        if (Gate::denies('create-post')) {
            return $this->unauthorized();
        }

        $input = $request->all();

        $validationRules = [
            'title'   => 'required|min:5',
            'content' => 'required|min:10',
            'status'  => 'required|in:draft,published',
            'image'   => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ];

        $validator = \Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post = Post::create([
            'title'   => $input['title'],
            'content' => $input['content'],
            'status'  => $input['status'],
            'user_id' => Auth::user()->id, // pemilik = user yang login
        ]);

        // jika ada image yang diupload
        if ($request->hasFile('image')) {
            $post->image = $this->saveImage($request->file('image'), $post);
            $post->save();
        }

        return response()->json($post, 200);
    }

    // GET /post/{id}  (Read detail) - Tantangan 2
    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        // authorization
        if (Gate::denies('detail-post', $post)) {
            return $this->unauthorized();
        }

        $post->load('user:id,name');

        return response()->json($post, 200);
    }

    // PUT /post/{id}  (Update)
    public function update(Request $request, $id)
    {
        $input = $request->all();

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        // authorization
        if (Gate::denies('update-post', $post)) {
            return $this->unauthorized();
        }

        $validationRules = [
            'title'   => 'required|min:5',
            'content' => 'required|min:10',
            'status'  => 'required|in:draft,published',
        ];

        $validator = \Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // user_id sengaja tidak ikut diubah (pemilik post tetap)
        $post->fill([
            'title'   => $input['title'],
            'content' => $input['content'],
            'status'  => $input['status'],
        ]);
        $post->save();

        return response()->json($post, 200);
    }

    // DELETE /post/{id}  (Delete) - Tantangan 3
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        // authorization
        if (Gate::denies('delete-post', $post)) {
            return $this->unauthorized();
        }

        $post->delete();
        $message = ['message' => 'deleted successfully', 'post_id' => $id];

        return response()->json($message, 200);
    }

    // POST /post/{id}/image  (upload / ganti image post) - Tantangan 1
    public function uploadImage(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        // authorization (sama seperti update)
        if (Gate::denies('update-post', $post)) {
            return $this->unauthorized();
        }

        $validator = \Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // hapus image lama
        if ($post->image) {
            $old = storage_path('uploads/image_post') . '/' . $post->image;
            if (file_exists($old)) {
                unlink($old);
            }
        }

        $post->image = $this->saveImage($request->file('image'), $post);
        $post->save();

        return response()->json($post, 200);
    }

    // GET /post/image/{imageName}  (tanpa login) - Tantangan 2
    public function image($imageName)
    {
        $imagePath = storage_path('uploads/image_post') . '/' . basename($imageName);

        if (file_exists($imagePath)) {
            $file = file_get_contents($imagePath);
            $mime = function_exists('mime_content_type') ? mime_content_type($imagePath) : 'image/jpeg';

            return response($file, 200)->header('Content-Type', $mime);
        }

        return response()->json(array(
            "message" => "Image not found"
        ), 401);
    }

    // simpan file image post, return nama file: post_{id}_{waktu}.{ext}
    private function saveImage($file, $post)
    {
        $extension = $file->guessExtension() ?: 'jpg';
        $imageName = 'post_' . $post->id . '_' . time() . '.' . $extension;
        $file->move(storage_path('uploads/image_post'), $imageName);

        return $imageName;
    }
}
