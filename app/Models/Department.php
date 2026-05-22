<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'office_id',
    ];

    /**
     * Each department belongs to one office.
     */
    public function office()
    {
        return $this->belongsTo(Office::class, 'office_id');
    }
}
