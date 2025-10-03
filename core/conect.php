<?php
// conexão.php
$host = '127.0.0.1';      // ou o host do seu servidor MySQL
$db   = 'algoritmo';  // nome do seu banco de dados
$user = 'root';        // usuário do MySQL
$pass = 'admin';          // senha do MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // mostra erros
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // retorna array associativo
    PDO::ATTR_EMULATE_PREPARES   => false,                  // evita problemas de segurança
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // em produção você pode logar o erro ao invés de exibir
    exit('Falha ao conectar ao banco de dados: ' . $e->getMessage());
}
