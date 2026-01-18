<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestResponse extends Model
{
    protected $fillable = [
        'blood_request_id',
        'response',
        'admin_notes',
        'admin_id',
        'available_units',
        'response_date',
    ];

    protected $casts = [
        'response_date' => 'datetime',
    ];

    public function bloodRequest()
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
