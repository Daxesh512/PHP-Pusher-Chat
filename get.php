<?php

require 'config.php';

$data = $database->select('messages', '*');

header('Content-type: application/json; charset=utf-8');
echo json_encode($data);