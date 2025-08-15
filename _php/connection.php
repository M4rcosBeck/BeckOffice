<?php
    $ht = "localhost";
    $lg = "root";
    $pw = "";
    $db = "beckoffice_teste";
    
    // $ht = "localhost";
    // $lg = "beckof97_adm_beck";
    // $pw = "bd_beck2023_!#$%";
    // $db = "beckof97_beckoffice";
    
    try {
        $pdo = new PDO("mysql:host=$ht;dbname=$db", $lg, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        // Em produção, não exiba informações detalhadas sobre o erro.
        die("Erro ao conectar com o banco de dados.");
    }
?>