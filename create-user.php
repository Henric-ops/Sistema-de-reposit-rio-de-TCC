<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    // Check if user exists
    if (!User::where('email', 'admin@tcc.com')->exists()) {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@tcc.com',
            'password' => Hash::make('password123'),
        ]);
        echo "✓ Usuário admin@tcc.com criado com sucesso!\n";
        echo "Senha: password123\n";
    } else {
        echo "✓ Usuário admin@tcc.com já existe.\n";
    }
    
    // List all users
    $users = User::all();
    echo "\nUsuários no banco:\n";
    foreach ($users as $user) {
        echo "- {$user->name} ({$user->email})\n";
    }
} catch (\Exception $e) {
    echo "✗ Erro: " . $e->getMessage() . "\n";
}
