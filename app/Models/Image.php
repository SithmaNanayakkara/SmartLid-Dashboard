<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ['worker_id','helmet_id','image_path','alert_type'];

    public function worker() { return $this->belongsTo(Worker::class); }
    public function helmet() { return $this->belongsTo(Helmet::class); }
}
