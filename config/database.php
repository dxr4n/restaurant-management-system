<?php

$host = "localhost";
$port = 3306;
$dbname = "sistema_restaurante";
$username = "root";
$password = "";

$conexion = new mysqli($host, $username, $password, $dbname, $port);

if ($conexion->connect_error) {
    die("Error de conexión" . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
