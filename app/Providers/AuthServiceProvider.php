<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Boot the authentication services for the application.
     *
     * @return void
     */
    public function boot()
    {
        /**
         * Register policy
         */

        // Read all posts: hanya editor & admin
        Gate::define('read-post', function ($user) {
            return $user->role == 'editor' || $user->role == 'admin';
        });

        // Create post: hanya editor & admin (Tantangan 1)
        Gate::define('create-post', function ($user) {
            return $user->role == 'editor' || $user->role == 'admin';
        });

        // Read detail post (Tantangan 2)
        Gate::define('detail-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } elseif ($user->role == 'editor') {
                return $post->user_id == $user->id;
            }
            return false;
        });

        // Update post
        Gate::define('update-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } elseif ($user->role == 'editor') {
                return $post->user_id == $user->id;
            }
            return false;
        });

        // Delete post (Tantangan 3)
        Gate::define('delete-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } elseif ($user->role == 'editor') {
                return $post->user_id == $user->id;
            }
            return false;
        });

        /** Register policy end */

        // authentication
        $this->app['auth']->viaRequest('api', function ($request) {
            if ($request->input('api_token')) {
                return User::where('api_token', $request->input('api_token'))->first();
            }
        });
    }
}
