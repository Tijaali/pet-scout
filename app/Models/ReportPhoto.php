<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportPhoto extends Model
{
    protected $fillable = ['found_report_id', 'url', 'variant', 'position', 'width', 'height', 'hash'];
    protected $casts = [
        'position' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'hash' => 'string',
    ];
    public function foundReport()
    {
        return $this->belongsTo(FoundReport::class, 'found_report_id');
    }
}
