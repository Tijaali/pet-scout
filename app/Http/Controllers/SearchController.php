<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\PetSearchClient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function __construct(private PetSearchClient $search) {}

    public function search(SearchRequest $req)
    {
        $q = $req->validated();

        // Optional: store the uploaded query image and get URL
        $imageUrl = null;
        $localPath = null;
        if (!empty($q['image'])) {
            $hash = md5_file($req->file('image')->getRealPath());
            $ext  = $req->file('image')->extension();
            $name = Str::uuid() . "-{$hash}.{$ext}";
            $path = $req->file('image')->storeAs('lost', $name, 'public');
            $imageUrl = asset('storage/' . $path);
            $localPath = storage_path('app/public/' . $path);
        }

        $payload = [
            'image_url'       => $imageUrl,
            'local_path'       => $localPath,
            'species'         => $q['species'],
            'breed'           => $q['breed'] ?? null,
            'colors'          => $q['colors'] ?? [],
            'sex'             => $q['sex'] ?? null,
            'collar'          => $q['collar'] ?? null,
            'markings'        => $q['markings'] ?? null,
            'notes'           => $q['notes'] ?? null,
            'lost_lat'        => $q['lost_lat'] ?? null,
            'lost_lng'        => $q['lost_lng'] ?? null,
            'lost_time'       => isset($q['lost_time']) ? (new \Carbon\Carbon($q['lost_time']))->toIso8601String() : null,
            'search_radius_km' => $q['search_radius_km'] ?? 15,
            'k_img'           => 100,
            'k_txt'           => 100,
            'topk'            => 20,
        ];

        $results = $this->search->search($payload);
        return response()->json($results);
    }
}
