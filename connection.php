<?php
$dsn = 'mysql:host=localhost;dbname=php_crud_pdo_db';

try{
    $pdo = new PDO($dsn , 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

}catch(PDOException $e ){
echo "error connection " . $e->getMessage();
}