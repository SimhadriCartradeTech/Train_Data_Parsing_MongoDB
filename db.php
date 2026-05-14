<?php
require 'vendor/autoload.php';

$client=new MongoDB\Client("mongodb://localhost:27017/");

$train=$client->railway->train;
$station=$client->railway->station;

?>