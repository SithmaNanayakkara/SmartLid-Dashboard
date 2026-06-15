<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model

{
    protected $fillable = ['name','employee_id','email','phone'];

    public function helmet() { return $this->hasOne(Helmet::class); }
    public function alerts() { return $this->hasMany(Alert::class); }
    public function images() { return $this->hasMany(Image::class); }
    public function certification() { return $this->hasOne(WorkerCertification::class); }
}


