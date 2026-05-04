<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstallationPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'installation_id',
        'path',
        'original_name',
        'size',
    ];

    public function installation()
    {
        return $this->belongsTo(Installation::class);
    }
}

