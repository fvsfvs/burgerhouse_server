<?php

use App\Controller\BranchController;
use App\Controller\CheckAppController;
use App\Controller\EmployeeController;
use App\Controller\EmployeePositionController;
use App\Kernel\Config;
use App\Kernel\Db;
use App\Kernel\Auth;
use App\Enums\Roles;
use App\Kernel\Log;

class Router
{
    private $pathPrefix = '/burgerhouse/salaryapi';
    private ?array $app = null;
    private ?string $method = null;
    private ?string $path = null;
    public function __construct($app)
    {
        $this->app = $app;
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    public function route()
    {
        //$this->path = str_replace($this->pathPrefix, '', $this->path);
        $this->path = str_replace(Config::get('pathPrefix'), '', $this->path);

        $route = match ("{$this->method} {$this->path}") {
            'GET /checkapp' => [
                'controller' => CheckAppController::class,
                'action' => 'index',
                'roles' => [Roles::ADMIN->value, Roles::BRANCH->value]
            ],
            'GET /employees' => [
                'controller' => EmployeeController::class,
                'action' => 'index',
                'roles' => [Roles::ADMIN->value, Roles::BRANCH->value]
            ],

            'POST /employees/update' => [
                'controller' => EmployeeController::class,
                'action' => 'update',
                'roles' => [Roles::ADMIN->value]
            ],

            'GET /employeepositions' => [
                'controller' => EmployeePositionController::class,
                'action' => 'index',
                'roles' => [Roles::ADMIN->value, Roles::BRANCH->value]
            ],

            'POST /employeepositions/update' => [
                'controller' => EmployeePositionController::class,
                'action' => 'update',
                'roles' => [Roles::ADMIN->value]
            ],

            'GET /branches' => [
                'controller' => BranchController::class,
                'action' => 'index',
                'roles' => [Roles::ADMIN->value, Roles::BRANCH->value]
            ],

            'POST /branches/update' => [
                'controller' => App\Controller\BranchController::class,
                'action' => 'update',
                'roles' => [Roles::ADMIN->value]
            ],

            'POST /shifts/open' => [
                'controller' => App\Controller\ShiftController::class,
                'action' => 'openShift',
                'roles' => [Roles::ADMIN->value, Roles::BRANCH->value]
            ],

            'POST /shifts/close' => [
                'controller' => App\Controller\ShiftController::class,
                'action' => 'closeShift',
                'roles' => [Roles::ADMIN->value, Roles::BRANCH->value]
            ],

            default => null,
        };

        $result = $this->getResult($route);

        if(!empty($result['error'])) {
            Log::write("App: {$this->app['name']}, Controller: {$route['controller']}, Action: {$route['action']}, "
                . "Error: {$result['error']}");
        }

        return $this->getResult($route);
    }

    private function getResult($route)
    {
        $query = $_GET;
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        header('Content-Type: application/json');

        if ($route === null) {
            http_response_code(404);
            exit;
        }

        if (!in_array($this->app['role_name'], $route['roles'], true)) {
            http_response_code(403);
            exit;
        }

        if (!class_exists($route['controller'])) {
            http_response_code(404);
            exit;
        }

        $controller = new $route['controller'];

        if (!method_exists($controller, $route['action'])) {
            http_response_code(404);
            exit;
        }

        return $controller->{$route['action']}($query, $data);
    }
}