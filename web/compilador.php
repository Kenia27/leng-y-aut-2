<?php

$codigo = file_get_contents("php://input");
file_put_contents("../input.txt", $codigo);

// 1. ejecutar Java (crea BD + tablas)
$output = shell_exec("java antlr.Test 2>&1");

// 2. leer SQL generado
$sql = file_get_contents("../output.sql");

// 3. detectar nombre de BD (simple)
preg_match('/CREATE DATABASE (\w+)/', $sql, $match);

$dbname = isset($match[1]) ? $match[1] : "postgres";

// 4. conectar a postgres o nueva BD
$conn = pg_connect("host=localhost dbname=$dbname user=postgres password=1234");

if (!$conn) {
    echo "Error conexión PostgreSQL\n";
    echo $output;
    exit;
}

// 5. ejecutar SQL de tablas
$queries = explode(";", $sql);

foreach ($queries as $q) {
    if (trim($q) != "" && stripos($q, "CREATE TABLE") !== false) {
        pg_query($conn, $q);
    }
}

echo "✔ Sistema ejecutado correctamente\n\n";
echo $output;
echo "\n\nSQL:\n";
echo $sql;

?>