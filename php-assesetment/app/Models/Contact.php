<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
      protected $table = '_contact';
      protected $fillable = [
        'company_id',
        'first_name',
        'last_name',
        'email',
        'title'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
