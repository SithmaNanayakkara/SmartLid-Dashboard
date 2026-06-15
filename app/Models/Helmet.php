<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Helmet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'helmet_code',
        'worker_id',
        'status',
        'battery_level',
        'last_activity'
    ];

    public function worker() {
        return $this->belongsTo(Worker::class);
    }

    public function alerts() {
        return $this->hasMany(Alert::class);
    }

    public function images() {
        return $this->hasMany(Image::class);
    }
}
