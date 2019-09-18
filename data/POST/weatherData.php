<?php namespace weerapp;
/**
 * Created by PhpStorm.
 * User: bas
 * Date: 11-9-19
 * Time: 15:48
 */
require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/weatherApi.php');

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $city_name = $_POST['city_name'];
    $country = $_POST['country'];

    if (!($city_name) && !($country)) {
        die('Required POST data is missing.');
    }

    $api = new weatherApi("http://api.openweathermap.org/data/2.5/weather?q={$city_name},{$country}&units=imperial&appid=a52b95441e4565719874e554b5f10bf8");

    if ($api) {
        $temperature = $api->getTemprature();
        $min_temperature = $api->getMinTemperature();
        $max_temperature = $api->getMaxTemperature();

        if ($api->getResponseCode() === "invalid city or country") {
            $array = array('logged' => 'invalid location data');
            $json = json_encode($array);
            die($json);
        } else {
            if ($temperature && $max_temperature && $min_temperature) {
                $array = array(
                    'min_temperature' => round($min_temperature, 1),
                    'temperature' => round($temperature, 1),
                    'max_temperature' => round($max_temperature, 1),
                    'log' => $api->getResponseAsArray(),
                    'icon_code' => $api->getIcon(),
                    'response_code' => $api->getResponseCode(),
                    'future' => $api->futureForecast(),
                );
                $json_encode = json_encode($array);
                die($json_encode);
            } else {
                die('Failed to instantiate API class');
            }
        }
    }

} else {
    die('Invalid request method');
}