<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Webinar extends Model
{
    protected $fillable = [
        'name',
        'description',
        'goto_webinar_key'
    ];

    public function event(){
        return $this->hasOne(WebinarEvent::class);
    }
    public function registrations(){
        return $this->hasMany(WebinarRegistration::class);
    }
}
