<?php

declare(strict_types=1);

use App\Database\Database;

$key = $argv[2];

if ($key === 'questions') {

    $db = new Database();

    $pdo = $db->conn();

    $sql = "CREATE TABLE IF NOT EXISTS questions (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    question_text TEXT NOT NULL,
    answer1 TEXT,
    answer2 TEXT,
    answer3 TEXT,
    answer4 TEXT,
    correct_answer INT NOT NULL CHECK (correct_answer BETWEEN 1 AND 4),
    created_at TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);

    echo "Таблица questions создана (или уже существует)\n";
}
