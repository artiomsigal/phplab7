<?php

function validation($value) {
    if (trim($value) === '') {
        return "Пожалуйста, заполните это поле.";
    }

    return "";
}

function getTrainings() {

    $file = "data.txt";

    if (!file_exists($file)) {
        return [];
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES);

    $trainings = [];

    foreach ($lines as $line) {

        $data = json_decode($line, true);

        if ($data) {
            $trainings[] = $data;
        }
    }

    return $trainings;
}