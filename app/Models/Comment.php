<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'user_id',
        'comment',
        'attachment',
        'status',
        'bukti',
        'created_at'
    ];

    // Relasi ke Complaints
    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }
    // Comment.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}

