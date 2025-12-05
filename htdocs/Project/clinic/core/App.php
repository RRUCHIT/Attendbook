<?php
class App
{
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        $controllerPath = ROOT . '/app/controllers/';

        if (isset($url[0]) && !empty($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            $controllerFile = $controllerPath . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            } else {
                // Handle plural/singular cases (e.g., appointments -> AppointmentController)
                if ($url[0] === 'appointments') {
                    $this->controller = 'AppointmentController';
                    unset($url[0]);
                }
            }
        }

        require_once $controllerPath . $this->controller . '.php';
        $this->controller = new $this->controller;

        if (isset($url[1])) {
            if(method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        // error_log("Controller: " . (is_object($this->controller) ? get_class($this->controller) : $this->controller));
        // error_log("Method: " . $this->method);
        // error_log("Params: " . print_r($this->params, true));

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            $rawUrl = $_GET['url'];
            error_log("Raw _GET['url'] in parseUrl: " . $rawUrl);
            return explode('/', filter_var(rtrim($rawUrl, '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
