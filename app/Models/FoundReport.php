<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use HasUuids;

class FoundReport extends Model

{
    public $incrementing = false;
    protected $keyType = 'string';
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }


    protected $fillable = [
        'id',
        'firebase_uid',
        'species',
        'breed',
        'colors',
        'sex',
        'collar',
        'markings',
        'notes',
        'found_time',
        'lat',
        'lng',
        'cover_image_url',
        'status',
        'geohash_5'
    ];

    protected $casts = [
        'colors'    => 'array',
        'collar'    => 'boolean',
        'found_time' => 'datetime',
        'lat'       => 'float',
        'lng'       => 'float',
    ];

    public function photos()
    {
        return $this->hasMany(ReportPhoto::class, 'found_report_id');
    }
}
