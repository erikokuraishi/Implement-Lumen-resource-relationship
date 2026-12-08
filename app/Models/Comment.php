<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['post_id', 'user_id', 'name', 'content'];

    public $timestamps = true;

    /** ----- Relationship ----- */

    // Comment dimiliki satu user (null kalau comment dari tamu)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Comment dimiliki satu post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
