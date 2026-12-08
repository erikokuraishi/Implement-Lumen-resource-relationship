<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Laravel\Lumen\Auth\Authorizable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Model implements AuthenticatableContract, AuthorizableContract, JWTSubject
{
    use Authenticatable, Authorizable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    /** ----- Relationship ----- */

    // One to many: satu user punya banyak post
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // One to many: satu user punya banyak comment
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // One to one: satu user punya satu profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
}
