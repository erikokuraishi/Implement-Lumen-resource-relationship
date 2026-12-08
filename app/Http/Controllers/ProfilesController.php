<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilesController extends Controller
{
    /**
     * POST /profiles  (wajib login)
     * Membuat profile, atau mengupdate kalau profile user ini sudah ada.
     * Kirim sebagai form-data supaya bisa upload file 'image'.
     */
    public function store(Request $request)
    {
        $input = $request->all();

        // validation
        $validationRules = [
            'first_name' => 'required|min:2',
            'last_name'  => 'required|min:2',
            'summary'    => 'required|min:10',
            'image'      => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ];

        $validator = \Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        // validation end

        // cek apakah profile dengan user_id terkait ada
        // kalau ada -> update, kalau tidak ada -> create
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        if (!$profile) {
            $profile = new Profile;
            $profile->user_id = Auth::user()->id;
        }

        $profile->first_name = $request->input('first_name');
        $profile->last_name  = $request->input('last_name');
        $profile->summary    = $request->input('summary');

        // jika ada image yang diupload
        if ($request->hasFile('image')) {
            // nama image terdiri dari {user_id}_{first_name}_{last_name}
            $firstName = preg_replace('/[^A-Za-z0-9_-]/', '_', $request->input('first_name'));
            $lastName  = preg_replace('/[^A-Za-z0-9_-]/', '_', $request->input('last_name'));

            $imageName = Auth::user()->id . '_' . $firstName . '_' . $lastName;
            $request->file('image')->move(storage_path('uploads/image_profile'), $imageName);

            // hapus image yang sebelumnya (kalau namanya berbeda)
            if ($profile->image && $profile->image !== $imageName) {
                $currentImagePath = storage_path('uploads/image_profile') . '/' . $profile->image;
                if (file_exists($currentImagePath)) {
                    unlink($currentImagePath);
                }
            }

            $profile->image = $imageName;
        }

        // Save profile
        $profile->save();

        return response()->json($profile, 200);
    }

    /**
     * GET /profile/{userId}  (tanpa login)
     */
    public function show($userId)
    {
        $profile = Profile::where('user_id', $userId)->first();

        if (!$profile) {
            abort(404);
        }

        return response()->json($profile, 200);
    }

    /**
     * GET /profile/image/{imageName}  (tanpa login)
     */
    public function image($imageName)
    {
        // basename() mencegah akses file di luar folder upload
        $imagePath = storage_path('uploads/image_profile') . '/' . basename($imageName);

        if (file_exists($imagePath)) {
            $file = file_get_contents($imagePath);
            $mime = function_exists('mime_content_type') ? mime_content_type($imagePath) : 'image/jpeg';

            return response($file, 200)->header('Content-Type', $mime);
        }

        return response()->json(array(
            "message" => "Image not found"
        ), 401);
    }
}
