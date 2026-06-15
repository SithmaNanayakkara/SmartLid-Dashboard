<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'worker_id',
        'helmet_id',
        'type',
        'severity',
        'score',
        'details',
        'occurred_at',
        'status'
    ];

    public function worker() {
        return $this->belongsTo(Worker::class);
    }

    public function helmet() {
        return $this->belongsTo(Helmet::class);
    }
}
