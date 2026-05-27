<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Role extends Model
{
    use LogsActivity;
    
    protected $fillable = ['name'];
    public function users() { return $this->belongsToMany(User::class); }
}