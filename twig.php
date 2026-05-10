<?php

require_once "vendor/autoload.php";

$loader = new \Twig\Loader\FilesystemLoader('templates_twig');

$twig = new \Twig\Environment($loader);

echo $twig->render('form.twig');