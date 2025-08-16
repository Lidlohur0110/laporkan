<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $guarded=['id'];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // Relasi untuk mengambil semua komentar yang berhubungan dengan pengaduan
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
