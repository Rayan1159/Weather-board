<?php namespace weerapp;
require_once($_SERVER['DOCUMENT_ROOT'] . '/' . 'classes/weatherApi.php');
require($_SERVER['DOCUMENT_ROOT'] . '/' . 'vendor/autoload.php');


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
    private $twig_loader, $twig;

    /**
     * routeController constructor.
     * @param $url
     */
    public function __construct($url){
        parent::__construct($url);

        $this->twig_loader = new \Twig\Loader\FilesystemLoader($_SERVER['DOCUMENT_ROOT'] . '/' . 'views');
        $this->twig = new \Twig\Environment($this->twig_loader);

    }


    /**
     * Renders the template using specified data.
     *
     * @param $template
     * @param array $variables
     * @return string
     */
    public function renderTemplate($template, array $variables) {
        try {
            return $this->twig->render($template, $variables);
        } catch (\Exception $e) {
            die($e);
        }
    }

}
