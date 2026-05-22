<?php
// Teste de conexão com banco de dados
require_once __DIR__ . '/vendor/autoload.php';

$config = [
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'crudtcc',
    'username' => 'root',
    'password' => '',
];

try {
    $link = mysqli_connect($config['host'], $config['username'], $config['password'], $config['database']);
    if ($link) {
        echo "✓ Conexão com banco de dados bem-sucedida!\n";
        
        // Listar usuários
        $result = mysqli_query($link, "SELECT * FROM users");
        echo "\nUsuários no banco:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "- {$row['name']} ({$row['email']})\n";
        }
        
        // Inserir usuário admin se não existir
        $check = mysqli_query($link, "SELECT * FROM users WHERE email='admin@tcc.com'");
        if (mysqli_num_rows($check) == 0) {
            $password = password_hash('password123', PASSWORD_BCRYPT);
            $name = 'Administrador';
            $email = 'admin@tcc.com';
            $query = "INSERT INTO users (name, email, password, created_at, updated_at) VALUES ('$name', '$email', '$password', NOW(), NOW())";
            if (mysqli_query($link, $query)) {
                echo "\n✓ Usuário admin criado com sucesso!\n";
                echo "Email: admin@tcc.com\n";
                echo "Senha: password123\n";
            } else {
                echo "\n✗ Erro ao criar usuário: " . mysqli_error($link) . "\n";
            }
        } else {
            echo "\n✓ Usuário admin já existe!\n";
        }
        
        mysqli_close($link);
    } else {
        echo "✗ Erro ao conectar: " . mysqli_connect_error() . "\n";
    }
} catch (Exception $e) {
    echo "✗ Erro: " . $e->getMessage() . "\n";
}
