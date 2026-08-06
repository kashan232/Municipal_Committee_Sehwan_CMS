<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
    
    public function tehsils()
    {
        return $this->hasMany(Tehsil::class, 'district_id');
    }

    public function ucs()
    {
        return $this->hasMany(Uc::class, 'district_id');
    }
    
}
