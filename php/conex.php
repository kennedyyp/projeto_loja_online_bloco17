<?php

$config = require "/opt/lampp/config/banco.php";

$server = $config['host'];
$user = $config['usuario'];
$password = $config['senha'];
$db = $config['banco'];

$conn = new mysqli($server, $user, $password, $db);

$conn->set_charset("utf8mb4");

?>