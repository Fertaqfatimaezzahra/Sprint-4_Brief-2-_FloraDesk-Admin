<?php 
require 'config.php';
echo "ok" ;
require 'src/plantes.php' ;
$plantes = get_plants($pdo);

print_r($plantes);