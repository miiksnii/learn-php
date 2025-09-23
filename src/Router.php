<?php

namespace App;

class Router
{

  private $path = "/";
  public function __construct($path)
  {
    $this->path = $path;
  }

  public function match($route)
  {
    foreach (self::$routes["path"] as $route) {
      if (preg_match($route, $this->path)) {
        return $route;
      }
    }
    return false;
  }

  private static $routes = [];

  public static function getRoutes()
  {
    return self::$routes;
  }

  public static function addRoute($path, $action)
  {
    self::$routes[$path] = $action;
  }

  public static function getPath(){
    return self::$path;
  }

}


