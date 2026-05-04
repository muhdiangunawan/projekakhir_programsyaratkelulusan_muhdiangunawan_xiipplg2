<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installation extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'address',
        'installation_date',
        'technician_id',
        'network_type',
        'notes',
        'status',
    ];

    protected $casts = [
        'installation_date' => 'date',
    ];

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function photos()
    {
        return $this->hasMany(InstallationPhoto::class);
    }
}

