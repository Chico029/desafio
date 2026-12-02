<?php
// Configuracao para XAMPP local. Ajuste os dados conforme seu computador.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'desafio_php_junior';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $erro) {
    error_log('Erro de conexao com MySQL: ' . $erro->getMessage());
    http_response_code(500);
    exit('Nao foi possivel conectar ao banco. Confira o MySQL, o banco.sql e o arquivo conexao.php.');
}
