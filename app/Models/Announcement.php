<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    // Table name (optional if it matches plural form)
    protected $table = 'announcements';

    // ✅ Allow these fields to be mass assigned
    protected $fillable = [
        'title',
        'content',
        'created_at',
        'updated_at',
    ];
}
