<?php
use weerapp\routeController;
require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/controller/routeController.php');
//$land_naam = str_replace(',NL', '', )

$display = new routeController('http://api.openweathermap.org/data/2.5/weather?q=Goes,NL&units=imperial&appid=a52b95441e4565719874e554b5f10bf8');
$collector = new Phroute\Phroute\RouteCollector();

try {

    /**
     * Shows index and basic weather info
     */
    $collector->get('/', function () use($display) {
        return $display->renderTemplate('index.html',  array(
            'min_temperature' => round($display->getMinTemperature(), 1),
            'current_temperature' => round($display->getTemprature(), 1),
            'max_temperature' => round($display->getMaxTemperature(), 1),
            'json' => $display->readJSON($_SERVER['DOCUMENT_ROOT'] . '/data/countries.json'),
            'icon_code' => $display->getIcon(),
        ));
    });


    /**
     * Shows forecast for x amount of days
     */
    $collector->get('/maand', function () use ($display) {
        return $display->renderTemplate('maand.html', array(
            'future_forecast' => $display->futureForecast(),
            'graph_data' => $display->forecastGraph()
        ));
    });


    /**
     * Shows API Response for future forecast
     */
    $collector->get('/debug', function () use ($display) {
//        $json = json_encode($display->futureForecast());
        $json = json_encode($display->futureForecast());
        return "<pre>$json</pre>";
    });
} catch (Exception $exception) {
    die($exception->getMessage() . " " . $exception->getCode());
}

$dispatcher = new \Phroute\Phroute\Dispatcher($collector->getData());
echo $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));