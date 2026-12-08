<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // define column name
    protected $fillable = array('user_id', 'first_name', 'last_name', 'summary', 'image');

    // untuk melakukan update field created_at dan updated_at secara otomatis
    public $timestamps = true;

    /** ----- Relationship ----- */

    // Profile dimiliki satu user (one to one, kebalikan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
