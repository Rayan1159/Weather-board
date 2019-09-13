<?php

use weerapp\weatherApi;

require('vendor/autoload.php');
require($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/weatherApi.php');

$loader = New Twig\Loader\FilesystemLoader('views');
$twig = New Twig\Environment($loader);
$api = New weatherApi('http://api.openweathermap.org/data/2.5/weather?q=Goes,NL&units=imperial&appid=a52b95441e4565719874e554b5f10bf8');

$request = $_SERVER['REQUEST_URI'];

if (!($request)) {
    die('Something went wrong while retrieving request data from server');
}

if ($request === "/" && "/index.php") {
    $min_temperature = $api->getMinTemperature();
    $current_temperature = $api->getTemprature();
    $max_temperature = $api->getMaxTemperature();
    $json_data = $api->readJSON(__DIR__ . '/data/countries.json');

    echo $twig->render('index.html', array(
        'min_temperature' => round($min_temperature, 1),
        'current_temperature' => round($current_temperature, 1),
        'max_temperature' => round($max_temperature, 1),
        'json' => $json_data
    ));
}