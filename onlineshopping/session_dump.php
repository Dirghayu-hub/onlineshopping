<?php
session_start();
header('Content-Type: application/json');
echo json_encode([ 'session_id'=>session_id(), 'session'=>$_SESSION ], JSON_PRETTY_PRINT);
?>
