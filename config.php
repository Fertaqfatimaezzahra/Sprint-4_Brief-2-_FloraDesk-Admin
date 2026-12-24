<?php
$option = [
     PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
  try{
     $pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=floradesk;charset=utf8mb4','root','root',$option);   //DSN (Data Source Name).
  }catch(PDOException $e){
    die($e ->getMessage());
  }