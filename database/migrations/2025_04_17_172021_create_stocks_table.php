<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->integer('quantite');
            $table->integer('prix_unitaire');
            $table->unsignedBigInteger('drug_id');
            $table->unsignedBigInteger('drugstore_id');
            $table->foreign('drug_id')
                ->references('id')->on('drugs')
                ->onDelete('restrict')
                ->onUpdate('restrict');
            $table->foreign('drugstore_id')
                ->references('id')->on('drug_stores')
                ->onDelete('restrict')
                ->onUpdate('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
