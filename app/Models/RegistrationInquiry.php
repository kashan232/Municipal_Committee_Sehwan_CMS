<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistrationInquiry extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $guarded = [];

    public function agent()
    {
        return $this->belongsTo(User::class, 'Agent_id');
    }
}
