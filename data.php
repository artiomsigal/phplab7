<?php

require_once "src/functions.php";

$trainings = getTrainings();

require "templates/header.php";
require "templates/table.php";
require "templates/footer.php";