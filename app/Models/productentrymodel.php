<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class productentrymodel extends Model
{
    public function product()
    {
        return $this->belongsTo(productmodel::class,'pnameid','id');
    }
}
