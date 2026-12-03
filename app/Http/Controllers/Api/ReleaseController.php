<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Release;
use App\Models\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ReleaseController extends Controller
{
    public function index(): JsonResponse
    {
        $releases = Release::query()
            ->where('visible', true)
            ->with('tracks')
            ->inDisplayOrder()
            ->get()
            ->map(fn (Release $release): array => [
                'id' => $release->id,
                'title' => $release->title,
                'slug' => $release->slug,
                'description' => $release->description,
                'cover' => $release->cover ? Storage::disk('public')->url($release->cover) : null,
                'sort' => $release->sort,
                'tracks' => $release->tracks->sortBy(function (Track $track): array {
                    // ID3 track numbers can be stored as a position/total pair.
                    $number = trim(explode('/', $track->track_number ?? '', 2)[0]);

                    return [ctype_digit($number) ? (int) $number : PHP_INT_MAX, $track->id];
                })->values(),
                'created_at' => $release->created_at,
                'updated_at' => $release->updated_at,
            ]);

        return response()->json($releases);
    }
}
