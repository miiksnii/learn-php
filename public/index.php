<?php
include __DIR__ . "/../src/Router.php";

if (preg_match('/\.(?:png|jpg|jpeg|gif|css|js)$/', $_SERVER["REQUEST_URI"])) {
  return false;  // serve the requested resource as-is.
}


function dump(...$args) {
  echo '<pre>';
  var_dump($args);
  echo '</pre>';
}

spl_autoload_register(function($class){
  $class = substr($class, 4);
  dump($class);
  require_once __DIR__ ."/../src/$class.php";
});


use App\Router;
App\Router::addRoute('/', function () {

  $posts = [
      [
        'title' => 'World news 1',
        'published' => '16.09.2025',
        'author' => 'Kaspar',
        'body' => 'Some world news body 1'
      ],
      [
        'title' => 'World news 2',
        'published' => '16.09.2025',
        'author' => 'Martin',
        'body' => 'Some world news body 1'
      ],
      [
        'title' => 'World news 2',
        'published' => '16.09.2025',
        'author' => 'Suursalu',
        'body' => 'Some world news body 1'
      ]
    ];
    include __DIR__ . '/../views/index.php';
});

App\Router::addRoute('/us', function () {

  $posts = [
      [
        'title' => 'US news 1',
        'published' => '16.09.2025',
        'author' => 'Kaspar',
        'body' => 'Some US news body 1'
      ],
      [
        'title' => 'U.S news 2',
        'published' => '16.09.2025',
        'author' => 'Martin',
        'body' => 'Some U.S news body 2'
      ],
      [
        'title' => 'U.S news 2',
        'published' => '16.09.2025',
        'author' => 'Suursalu',
        'body' => 'Some U.S news body 3'
      ]
    ];
    include __DIR__ . '/../views/us.php';
});

$router = new Router($_SERVER['REQUEST_URI']);
$match = $router->match($router->getPath());
if($match){
  call_user_func($match['action']);
}else{
  echo '404 not found';
}










