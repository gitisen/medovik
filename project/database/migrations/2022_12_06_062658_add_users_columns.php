<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsersColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('confectionery_name_full')->nullable();
            $table->string('confectionery_name_abbreviated')->nullable();
            $table->string('ogrn')->nullable();
            $table->string('inn')->nullable();
            $table->string('kpp')->nullable();
            $table->string('okved')->nullable();
            $table->date('date_of_state_registration')->nullable();
            $table->string('legal_address')->nullable();
            $table->string('actual_address')->nullable();
            $table->string('authorized_capital')->nullable();
            $table->string('founders')->nullable();
            $table->string('date_of_filling_employees_count')->nullable();
            $table->string('confectionery_specialization')->nullable();
            $table->integer('cancel_time')->default(30);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
