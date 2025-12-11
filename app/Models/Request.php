<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
     protected $fillable = [];

    public function items()
    {
        return $this->hasMany(RequestItem::class);
    }
}
