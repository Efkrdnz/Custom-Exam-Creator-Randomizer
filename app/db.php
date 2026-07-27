<?php
$config = require 'config.php';

try{
    $db = new PDO('mysql:host=' . $config['db']['host'] . ';dbname=' . $config['db']['dbname'], $config['db']['user'], $config['db']['pass']);
    $db->exec("set names utf8");

}catch (PDOException $e){
    echo $e;
}
