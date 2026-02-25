<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebinarEvent extends Model
{
    protected $fillable = [
        'webinar_id',
        'start_time',
        'end_time',
    ];

    public function webinar(){
        return $this->belongsTo(Webinar::class);
    }
}
