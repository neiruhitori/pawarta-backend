<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,avi,mkv,pdf,doc,docx,xls,xlsx|max:10240', // 10MB max
        ]);

        if ($request->file('file')) {
            $file = $request->file('file');
            $path = $file->store('media', 'public');
            $url = asset('storage/' . $path);

            return response()->json([
                'filename' => $url,
            ]);
        }

        return response()->json(['error' => 'File not uploaded'], 400);
    }
}