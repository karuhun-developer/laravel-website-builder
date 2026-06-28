<?php

namespace App\Http\Controllers;

use App\Models\PageMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageMediaController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'max:102400', 'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/svg+xml,video/mp4,video/webm,video/ogg'],
            'page_id' => ['nullable', 'exists:pages,id'],
        ]);

        $uploadedMedia = [];

        foreach ($request->file('files') as $file) {
            $mimeType = $file->getMimeType();
            $fileType = str_starts_with($mimeType, 'image/') ? 'image' : 'video';
            $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();
            $folder = 'page-builder/'.$fileType.'s';

            $path = $file->storeAs($folder, $fileName, 'public');
            $url = Storage::disk('public')->url($path);

            $media = PageMedia::create([
                'page_id' => $request->page_id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_url' => $url,
                'mime_type' => $mimeType,
                'file_type' => $fileType,
                'file_size' => $file->getSize(),
            ]);

            // GrapeJS expects an object with a `src` property representing the URL
            $media->src = $url;
            $media->type = $fileType;

            $uploadedMedia[] = $media;
        }

        return response()->json([
            'success' => true,
            'data' => $uploadedMedia, // GrapeJS looks at data[] for the uploaded assets
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $media = PageMedia::query()
            ->when($request->type, fn ($q) => $q->where('file_type', $request->type))
            ->latest()
            ->limit(100)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $media,
        ]);
    }

    public function destroy(PageMedia $media): JsonResponse
    {
        Storage::disk('public')->delete($media->file_path);
        $media->delete();

        return response()->json(['success' => true]);
    }
}
