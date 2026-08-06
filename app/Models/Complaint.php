<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function taluka()
    {
        return $this->belongsTo(Tehsil::class, 'taluka_id');
    }

    public function uc()
    {
        return $this->belongsTo(Uc::class, 'uc_id');
    }

    public function remarks()
    {
        return $this->hasMany(ComplainRemark::class, 'complain_id')->orderBy('created_at', 'desc');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'Agent_id');
    }
}
