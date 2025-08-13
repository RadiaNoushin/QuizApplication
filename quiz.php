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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webtech Quiz</title>
    
</head>
<body>
    <h1>Webtech Quiz</h1>

    <form method="POST" action="results.php"> 
        <?php foreach ($questions as $index => $question): ?>
            <div class="question">
                <p><?php echo ($index + 1) . ". " . $question['question']; ?></p>
                <?php foreach ($question['options'] as $optionIndex => $option): ?>
                    <input type="radio" name="answer_<?php echo $index; ?>" value="<?php echo $optionIndex; ?>" required>
                    <?php echo $option; ?><br>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <br>
        <input type="submit" value="Submit Quiz">
    </form>
</body>
</html>
