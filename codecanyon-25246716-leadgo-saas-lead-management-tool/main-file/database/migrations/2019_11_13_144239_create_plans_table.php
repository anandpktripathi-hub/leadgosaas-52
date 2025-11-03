<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name',100)->unique();
            $table->decimal('price',15,2)->default('0.00');
            $table->string('duration',100);
            $table->integer('max_users')->default(0);
            $table->integer('max_clients')->default(0);
            $table->integer('max_deals')->default(0);
            $table->integer('company_storage')->default(0);
            $table->string('enable_chatgpt')->default('off');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plans');
    }
}
