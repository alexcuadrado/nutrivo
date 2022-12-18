<?php

use App\Models\Form;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forms_data', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Form::class);
            $table->foreignIdFor(User::class);
            $table->json('data');
            $table->timestamps();
            
            $table->unique(['form_id', 'user_id']); //Es unica la combinacion de ambas
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('forms_data');
    }
};
