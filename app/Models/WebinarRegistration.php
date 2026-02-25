<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebinarRegistration extends Model
{
    protected $fillable = [
        'webinar_id',
        'name',
        'email',
        'goto_registrant_key',
    ];

    public function webinar(){
        return $this->belongsTo(Webinar::class);
    }
}
