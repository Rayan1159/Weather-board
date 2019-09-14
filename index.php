<?php
use weerapp\routeController;
require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/controller/routeController.php');
$router = new routeController('http://api.openweathermap.org/data/2.5/weather?q=Goes,NL&units=imperial&appid=a52b95441e4565719874e554b5f10bf8', $_SERVER['REQUEST_URI']);
$router->renderView();