<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = [
        'name','path','type','user_id','file_path'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
