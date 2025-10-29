<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVendorColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('correspondent_account')->nullable();
            $table->string('bank_bik')->nullable();
            $table->text('shareholders')->nullable();
            $table->string('auth_person_fullname')->nullable();
            $table->string('auth_person_fullname_rod')->nullable();
            $table->string('auth_person_doc')->nullable();
            $table->string('auth_person_doc_rod')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
}
