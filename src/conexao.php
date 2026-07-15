<?php

$pdo = new PDO(
    sprintf('mysql:host=%s;dbname=%s', getenv('DB_HOST') ?: 'localhost', getenv('DB_NAME') ?: 'serenatto'),
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASSWORD') ?: ''
);
