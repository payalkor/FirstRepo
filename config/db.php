<?php
require __DIR__ . '/../../../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ .'/../../../');
$dotenv->load();

$host =$_ENV['HOST'];
$port =$_ENV['PORT'];
$dbname =$_ENV['DBNAME'];
$user =$_ENV['USER'];
$password = $_ENV['PASSWORD'];

$con = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$con) {
   die("Database connection failed");
}
 