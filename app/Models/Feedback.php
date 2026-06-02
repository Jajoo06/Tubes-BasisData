<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Feedback extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'feedbacks';
    protected $collection = 'feedbacks';
    
    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'notelp',
        'deskripsi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
