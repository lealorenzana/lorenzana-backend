<?php
header('Content-Type: application/json');
echo json_encode(['message' => 'Direct PHP API is working', 'path' => __DIR__]);
?>