<?php


$duplicateQuestions = ['44', '44', '44', '55', '55', '56'];
print_r($duplicateQuestions);

print("<br>");
print("<br>");
print("<br>");

//Get count of duplicate questions
$duplicateQuestionsCount = array_count_values($duplicateQuestions);

foreach($duplicateQuestionsCount as $key => $value) {
    if($value === 1) {
        echo "Single question: " . $key . " found " . $value . " times<br>";
        if (($key = array_search($key, $duplicateQuestions)) !== false) {
            unset($duplicateQuestions[$key]);
        }
    }
}

print_r($duplicateQuestions);




?>