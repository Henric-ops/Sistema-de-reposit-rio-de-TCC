<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cria um usuário administrador para o sistema';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            // Deletar usuário existente se houver
            User::where('email', 'admin@tcc.com')->delete();

            // Criar novo usuário admin
            $user = User::create([
                'name' => 'Administrador',
                'email' => 'admin@tcc.com',
                'password' => Hash::make('password123'),
            ]);

            $this->info('✓ Usuário admin criado com sucesso!');
            $this->info('Email: admin@tcc.com');
            $this->info('Senha: password123');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('✗ Erro ao criar usuário: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
