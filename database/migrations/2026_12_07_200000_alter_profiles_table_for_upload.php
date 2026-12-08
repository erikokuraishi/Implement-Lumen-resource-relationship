<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProfilesTableForUpload extends Migration
{
    /**
     * Menyesuaikan tabel profiles dengan modul Upload Media:
     * first_name, last_name, summary, image
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('user_id');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->text('summary')->nullable()->after('last_name');
            $table->string('image', 100)->nullable()->after('summary');

            $table->dropColumn(['bio', 'phone', 'address']);
        });
    }

    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'summary', 'image']);

            $table->text('bio')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('address')->nullable();
        });
    }
}
