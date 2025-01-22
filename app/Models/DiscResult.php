<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscResult extends Model
{
    use HasFactory;

    protected $table = 'disc_result';

    protected $fillable = [
        'user',
        'style',
        'category_result'
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user', 'email');
    }
    
}
