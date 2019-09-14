<?php namespace weerapp;
use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\RouteParser;

require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/weatherApi.php');
require($_SERVER['DOCUMENT_ROOT'] . '/' . 'vendor/autoload.php');
error_reporting(E_ALL);

/**
 * Class routeController
 * @package weerapp
 */
Class routeController extends weatherApi {

    /**
     * Twig objects
     *
     * @var
     */
    private $request_path, $twig_loader, $twig;

    /**
     * Router object
     *
     * @var
     */
    private $router, $dispatcher;

    /**
     * routeController constructor.
     * @param $url
     */
    public function __construct($url, $path){
        parent::__construct($url);

        $this->twig_loader = new \Twig\Loader\FilesystemLoader($_SERVER['DOCUMENT_ROOT'] . '/' . 'views');
        $this->twig = new \Twig\Environment($this->twig_loader);
        $this->router = new RouteCollector(new RouteParser());
        $this->dispatcher = new Dispatcher($this->router->getData());

        $this->request_path = $path;

    }

    /**
     * Returns the request path.
     *
     * @return string
     */
    private function getPath() {
        return $this->request_path;
    }


    /**
     * Returns dispatcher response.
     *
     * @return mixed|null
     */
    private function dispatcherResponse() {
//        return $this->dispatcher->dispatch($_SERVER['REQUEST_METHOD'], parse_url($this->request_path, PHP_URL_PATH));
    }


    /**
     * Renders the given view path if it exists.
     */
    public function renderView() {
        if ($this->getPath() === '/' || '/index.php') {
            $json = $this->readJSON($_SERVER['DOCUMENT_ROOT'] . '/' . 'data/countries.json');
            echo $this->twig->render('index.html', array(
                'min_temperature' => round($this->getMinTemperature(), 1),
                'current_temperature' => round($this->getTemprature(), 1),
                'max_temperature' => round($this->getMaxTemperature(), 1),
                'json' => $json,
                'icon_code' => $this->getIcon(),
                'dispatch' => $this->dispatcherResponse()
            ));
        }
    }
}
