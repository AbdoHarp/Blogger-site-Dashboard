<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    private const UPLOAD_PATH = 'uploads/posts/';

    /**
     * Store an image dropped into the Summernote editor and return its URL.
     */
    public function image(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096'],
        ]);

        $file = $request->file('image');
        $filename = $file->hashName();
        $file->move(public_path(self::UPLOAD_PATH), $filename);

        return response()->json(['url' => asset(self::UPLOAD_PATH . $filename)]);
    }
}
