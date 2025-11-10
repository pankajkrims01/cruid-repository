<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    /**
     * pppppppppppp The table associated with the model (optional if table name = plural of model).
     */
    protected $table = 'posts';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];

    /**
     * Define relationship with User model.
     * Each post belongs to one user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
