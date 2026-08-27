<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
        ]);

        try {

            $file = $request->file('file');

            $path = $request->file('file')->store('uploads', 's3');

            if (!$path) {
                return response()->json([
                    'message' => 'File upload failed',
                ], 500);
            }

            return response()->json([
                'message' => 'File uploaded successfully!',
                'path' => $path,
                'url' => Storage::disk('s3')->url($path),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Upload error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}