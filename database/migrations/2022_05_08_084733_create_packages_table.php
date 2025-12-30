<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('package_name')->nullable();
            $table->string('slug')->nullable();
            $table->double('price')->nullable();
            $table->string('team_size')->nullable();
            $table->double('gift_amount')->nullable();
            $table->double('rank_amount')->nullable();
            $table->double('spill_amount')->nullable();
            $table->double('return_balance')->nullable();
            $table->string('image')->nullable();
            $table->text('feature')->nullable();
            $table->integer('status',5)->nullable();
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
        Schema::dropIfExists('packages');
    }
}
