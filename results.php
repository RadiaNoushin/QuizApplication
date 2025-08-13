<?php
$questions = [
    [
        "question" => "Which HTML tag is used to create a hyperlink?",
        "options" => ["&lt;link&gt;", "&lt;href&gt;", "&lt;a&gt;", "&lt;hyperlink&gt;"],
        "correct_answer" => 2
    ],
    [
        "question" => "What does &lt;td&gt; stand for ?",
        "options" => ["Table database", "Table data", "Table directory", "Table direct row"],
        "correct_answer" => 1
    ],
    [
        "question" => "Which HTML tag is used to create a form?",
        "options" => ["&lt;form&gt;", "&lt;input&gt;", "&lt;select&gt;", "&lt;textarea&gt;"],
        "correct_answer" => 0
    ]
];

$score = 0;
$total_questions = count($questions);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($questions as $index => $question) {
        if (isset($_POST["answer_$index"]) && $_POST["answer_$index"] == $question['correct_answer']) {
            $score++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webtech Quiz Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Quiz Results</h1>
    <h2>Your Score: <?php echo $score; ?> / <?php echo $total_questions; ?></h2>

    <h3>Correct Answers:</h3>
    <ul>
        <?php foreach ($questions as $index => $question): ?>
            <li>
                <?php echo ($index + 1) . ". " . $question['question']; ?><br>
                Correct Answer: <strong><?php echo $question['options'][$question['correct_answer']]; ?></strong><br>
                <?php if (isset($_POST["answer_$index"])): ?>
                    Your Answer: <strong><?php echo $question['options'][$_POST["answer_$index"]]; ?></strong>
                <?php else: ?>
                    Your Answer: <strong>Not Attempted</strong>
                <?php endif; ?>
            </li>
            <br>
        <?php endforeach; ?>
    </ul>
</body>
</html>
