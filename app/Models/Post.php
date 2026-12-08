<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = array('title', 'content', 'status', 'image', 'user_id');

    public $timestamps = true;

    /** ----- Relationship ----- */

    // Banyak post dimiliki satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Satu post punya banyak comment
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
