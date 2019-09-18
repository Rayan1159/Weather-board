<?php namespace weerapp;
ini_set("allow_url_fopen", 1);

/**
 * Class weatherApi
 * @package weerapp
 */
Class weatherApi {

    /**
     * @var string
     */
    private $url;
    /**
     * @var string
     */
    private $response, $count;
    /**
     * @var array
     */
    private $json_data;

    /**
     * weatherApi constructor.
     * @param $url
     */
    public function __construct($url) {
        $this->url = $url;
    }

    /**
     * Decodes JSON response and returns as array
     *
     * @return array
     */
    public function getResponseAsArray() {
        if(! $this->response){
            $this->response = file_get_contents($this->url);
        }
        $array = json_decode($this->response);

        return $array;
    }

    /**
     * Converts fahrenheit to celsius
     *
     * @param float|int $temperature
     * @return float|int
     */
    private function convertFahrenheitToCelsius($temperature) {
        return ($temperature - 32) / 1.8;
    }

    /**
     * Returns the temperature from API response
     *
     * @return float|int
     */
    public function getTemprature() {
        return $this->convertFahrenheitToCelsius($this->getResponseAsArray()->main->temp);
    }

    /**
     * Returns the weather description from API response
     *
     * @return string
     */
    public function getWeather() {
        return $this->getResponseAsArray()->weather[0]->description;
    }

    /**
     * Returns the minimum temperature for the day from API response
     *
     * @return float|int
     */
    public function getMinTemperature() {
        return $this->convertFahrenheitToCelsius($this->getResponseAsArray()->main->temp_min);
    }

    /**
     * Returns the maximum temperature for the day from API response
     *
     * @return float|int
     */
    public function getMaxTemperature() {
        return $this->convertFahrenheitToCelsius($this->getResponseAsArray()->main->temp_max);
    }

    /**
     * Returns the icon code from API response
     *
     * @return string
     */
    public function getIcon() {
        return $this->getResponseAsArray()->weather[0]->icon;
    }

    //TODO:
    //Add response code handling to improve debugging

    /**
     * Returns response code from API Response.
     * Performs certain actions on certain codes
     *
     * 404 => Return invalid location (string) || exception (string)
     *
     * @return string
     */
    public function getResponseCode() {
        $response_code = $this->getResponseAsArray()->cod;

        if ( $response_code === 404 ) {
            return 'invalid city or country';
        }
    }

    /**
     * Reads all data from JSON file and returns it as an array
     *
     * @param $file
     * @return array
     */
    public function readJSON($file) {
        $data = file_get_contents($file);
        if (! $this->json_data) {
            $this->json_data = json_decode($data);
        }
        return $this->json_data;
    }

//    public function graphData() {
//        $array = array();
//        foreach($this->getResponseAsArray()->list as $key => $data) {
//            $array[$key] = $data;
//        }
//        return $array;
//    }


    /**
     *
     */
    public function futureForecast() {
        $future = new weatherApi('https://api.openweathermap.org/data/2.5/forecast?q=Holland&cnt=5&units=metric&appid=a52b95441e4565719874e554b5f10bf8');

        $forecast_array = array();

        foreach($future->getResponseAsArray()->list as $key => $data) {
            $forecast_array[$key] = $data;
        }
        return $forecast_array;
    }

    public function forecastGraph() {
        $array = array();

        foreach($this->futureForecast()->main[0]->temp as $key => $data) {
            $array[$key] = $data;
        }
        return json_encode($array);
    }
}
