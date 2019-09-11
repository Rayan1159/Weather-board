<?php
namespace weerapp;
require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/weatherApi.php');

$api = new weatherApi('http://api.openweathermap.org/data/2.5/weather?q=Goes,NL&units=imperial&appid=a52b95441e4565719874e554b5f10bf8');

//die(json_encode($api->getWeather()));

//echo '<pre>';
//echo $api->getTemprature();
//echo '</pre>';

$json_data = $api->readJSON(__DIR__ . "/data/countries.json");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>weerapp</title>
    <base href="/">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/index.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.css" rel="stylesheet" type="text/css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.default.min.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="row justify-content-center wrapper">
    <div class="card text-center col-3" id="minimun_temperature">
        <div class="card-header">
            Min temperature
        </div>
        <div class="card-body">
            <?php echo round($api->getMinTemperature(), 1); ?>°c
        </div>
        <div class="card-footer">
            Weer icoon hier
        </div>
    </div>
    <div class="card text-center col-3" id="current_temperature">
        <div class="card-header">
            Current temperature
        </div>
        <div class="card-body">
            <?php echo round($api->getTemprature(), 1); ?>°c
        </div>
        <div class="card-footer">
            Weer icoon hier
        </div>
    </div>
    <div class="card text-center col-3">
        <div class="card-header">
            Max temperature
        </div>
        <div class="card-body" id="max_temperature">
            <?php echo round($api->getMaxTemperature(), 1); ?>°c
        </div>
        <div class="card-footer">
            Weer icoon hier
        </div>
    </div>
</div>

<div class="row justify-content-center wrapper" style="margin-top: 4%">
    <div class="card text-center col-9">
        <div class="card-header">Kies een locatie</div>
        <div class="card-body">
            <form class="">
                <div class="form-group">
                    <input type="text" placeholder="City" class="form-control" id="city">
                </div>
                <div class="form-group">
                    <select class="" id="country">
                        <?php
                            echo "<option selected=\"\">Selecteer een land</option>";
                            foreach($json_data as $key => $data){
                                echo "<option value=$data->code>$data->name</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <button class="btn btn-success col-12" id="search">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>


</body>
<script src="assets/js/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.js" type="text/javascript"></script>
<script src="assets/js/weatherAPI.js"></script>
</html>
