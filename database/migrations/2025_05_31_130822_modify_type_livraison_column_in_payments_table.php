<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('type_livraison')->change();
        });
    }
    
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Si tu veux pouvoir revenir en arrière, indique l'ancien type ici (ex: date)
            $table->date('type_livraison')->change();
        });
    }
    
};
