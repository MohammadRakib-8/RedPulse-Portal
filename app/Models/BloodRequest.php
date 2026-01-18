<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    protected $fillable = [
        'hospital_id',
        'blood_group',
        'units',
        'city',
        'status',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function response()
    {
        return $this->hasOne(RequestResponse::class);
    }
}
