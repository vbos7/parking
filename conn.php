<?php

// O PHP do MAMP roda em UTC por padrão, enquanto o MySQL grava a dt_entrada
date_default_timezone_set('America/Sao_Paulo');

$server = "localhost";
$username = "root";
$password = "root";
$database = "db_parking";
$conn = new mysqli($server, $username, $password, $database);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}