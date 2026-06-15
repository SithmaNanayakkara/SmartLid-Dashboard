<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerCertification extends Model
{
    protected $fillable = ['worker_id','worker_key_hex','data_hash','valid_until','revoked','exists'];
    protected $casts = ['valid_until' => 'datetime'];

    public function worker() { return $this->belongsTo(Worker::class); }
}
