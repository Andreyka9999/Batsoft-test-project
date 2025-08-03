<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'due_date', 'status',
    ];

    // The task is assigned to the user.
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
