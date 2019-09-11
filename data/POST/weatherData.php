<?php namespace weerapp;
/**
 * Created by PhpStorm.
 * User: bas
 * Date: 11-9-19
 * Time: 15:48
 */
require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/weatherApi.php');

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $api = new weatherApi("http://api.openweathemap.org/data/2.5/weather?q={$_POST['city_name']},{$_POST['country']}&units=imperial&appid=a52b95441e4565719874e554b5f10bf8");


    if ($api)
    {
        $temperature = $api->getTemprature();
        $max_temperature = $api->getMaxTemperature();
        $min_temperature = $api->getMinTemperature();

        if ($temperature && $max_temperature && $min_temperature) {
            die(array(
                'temperature' => $temperature,
                'max_temperature' => $max_temperature,
                'min_temperature' => $min_temperature
            ));
        } else {
            die('important data is missing!');
        }
    }

} else {
    die('Invalid request method');
}