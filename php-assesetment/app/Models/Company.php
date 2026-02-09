<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $table = '_company';
     protected $fillable = [
        'user_id',  // ← Make sure this is here!
        'name',
        'industry',
        'location',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
       // Add this method
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
