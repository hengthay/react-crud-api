<?php 
  $host = 'localhost';
  $dbname = 'crud_operation';
  $username = 'root';
  $password = '';

  try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ERRMODE_EXCEPTION, PDO::ATTR_ERRMODE);

    if(!$pdo) {
      echo 'Connection failed';
    }
  }catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
  }
?>