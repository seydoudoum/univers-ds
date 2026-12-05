<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rien à faire, la colonne rating existe déjà dans la table products
    }

    public function down(): void
    {
        // Rien à faire
    }
};