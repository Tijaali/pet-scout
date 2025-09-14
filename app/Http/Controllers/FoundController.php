<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFoundReportRequest;
use App\Services\PetSearchClient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\FoundReport;
use App\Models\ReportPhoto;

class FoundController extends Controller
{
    public function __construct(private PetSearchClient $search) {}

    public function store(StoreFoundReportRequest $req)
    {
        $data = $req->validated();

        // 1) Save main image with hash in filename (immutable)
        $hash = md5_file($req->file('image')->getRealPath());
        $ext  = $req->file('image')->extension();
        $name = Str::uuid() . "-{$hash}.{$ext}";
        $path = $req->file('image')->storeAs('found', $name, 'public');
        $url  = asset('storage/' . $path);
        $localPath = storage_path('app/public/' . $path);

        // 2) Create FoundReport
        $report = FoundReport::create([
            'id'             => Str::uuid(),
            'firebase_uid'   => $data['firebase_uid'] ?? null,
            'species'        => $data['species'],
            'breed'          => $data['breed'] ?? null,
            'colors'         => $data['colors'] ?? [],
            'sex'            => $data['sex'] ?? 'unknown',
            'collar'         => (bool)($data['collar'] ?? false),
            'markings'       => $data['markings'] ?? null,
            'notes'          => $data['notes'] ?? null,
            'found_time'     => $data['found_time'] ?? now(),
            'lat'            => $data['lat'] ?? null,
            'lng'            => $data['lng'] ?? null,
            'cover_image_url' => $url,
            'status'         => 'open',
        ]);

        // 3) Save photo row (original)
        ReportPhoto::create([
            'found_report_id' => $report->id,
            'url'            => $url,
            'variant'        => 'original',
            'position'       => 0,
            'hash'           => $hash,
        ]);

        // 4) Tell Python to index it
        $payload = [
            'id'        => $report->id,
            'image_url' => $report->cover_image_url,
            'local_path' => $localPath,
            'species'   => $report->species,
            'breed'     => $report->breed,
            'colors'    => $report->colors,
            'sex'       => $report->sex,
            'collar'    => $report->collar,
            'markings'  => $report->markings,
            'notes'     => $report->notes,
            'lat'       => $report->lat,
            'lng'       => $report->lng,
            'timestamp' => optional($report->found_time)->toIso8601String(),
        ];
        $this->search->upsert($payload);

        return response()->json($report->fresh('photos'), 201);
    }
}
