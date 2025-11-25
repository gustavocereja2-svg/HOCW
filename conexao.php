<?php
$host = "localhost";
$user = "root"; //usuário
$pass = ""; //senha
$db   = "hocworks2011";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>