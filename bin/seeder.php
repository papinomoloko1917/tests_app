<?php

declare(strict_types=1);

use App\Database\Database;

$command = $argv[2];

if ($command === 'questions') {

    $db = new Database();

    $pdo = $db->conn();

    $questions = require APP_PATH . '/bin/Repository/questions.php';

    $sql = "INSERT INTO questions (title, question_text, answer1, answer2, answer3, answer4, correct_answer) VALUES (:title, :question_text, :answer1, :answer2, :answer3, :answer4, :correct_answer)";

    $stmt = $pdo->prepare($sql);

    foreach ($questions as $question) {
        $stmt->execute([
            ':title' => $question['title'],
            ':question_text' => $question['question_text'],
            ':answer1' => $question['answer1'],
            ':answer2' => $question['answer2'],
            ':answer3' => $question['answer3'],
            ':answer4' => $question['answer4'],
            ':correct_answer' => $question['correct_answer']
        ]);
        echo $question['title'] . " заполнен\n";
    }
}
