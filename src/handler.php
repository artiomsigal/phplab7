<?php

require_once "src/functions.php";

$error_title = "";
$error_description = "";
$error_workout_date = "";
$error_duration = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $workout_date = $_POST['workout_date'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $intensity = $_POST['intensity'] ?? '';
    $place = $_POST['place'] ?? [];
    $type = $_POST['type'] ?? '';

    $error_title = validation($title);
    $error_description = validation($description);
    $error_workout_date = validation($workout_date);
    $error_duration = validation($duration);

    $today = date("Y-m-d");

    if ($workout_date > $today) {
        $error_workout_date = "Дата тренировки не может быть в будущем.";
    }

    if (
        $error_title === "" &&
        $error_description === "" &&
        $error_workout_date === "" &&
        $error_duration === ""
    ) {

        $data = [
            'title' => $title,
            'description' => $description,
            'workout_date' => $workout_date,
            'duration' => $duration,
            'intensity' => $intensity,
            'place' => $place,
            'type' => $type,
        ];

        file_put_contents(
            "data.txt",
            json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND
        );

        header("Location: index.php?success=1");
        exit();
    }
}