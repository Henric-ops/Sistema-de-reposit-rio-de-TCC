<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create default admin user if it doesn't exist
        if (!User::where('email', 'admin@tcc.com')->exists()) {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@tcc.com',
                'password' => Hash::make('password123'),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        User::where('email', 'admin@tcc.com')->delete();
    }
};
