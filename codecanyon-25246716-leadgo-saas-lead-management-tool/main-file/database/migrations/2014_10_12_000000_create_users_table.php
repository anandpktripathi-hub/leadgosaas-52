<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'users', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('type', 20);
            $table->string('avatar')->nullable();
            $table->string('lang', 10)->default('en');
            $table->string('job_title')->nullable();
            $table->integer('default_pipeline')->nullable();
            $table->integer('plan')->nullable();
            $table->float('company_storage')->default(0.00);
            $table->date('plan_expire_date')->nullable();
            $table->integer('requested_plan')->default(0);
            $table->integer('created_by');
            $table->integer('delete_status')->default(0);
            $table->integer('is_active')->default(1);
            $table->boolean('active_status')->default(0);
            $table->rememberToken();
            $table->timestamps();
        }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
