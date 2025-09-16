<?php


// echo '<pre>';
// var_dump($_SERVER);
// echo '</pre>';
switch($_SERVER['REQUEST_URI']){
  case '/':
  include __DIR__ . '/../views/index.php';
break;
  case '/us':
  include __DIR__ . '/../views/us.php';
default:
  echo '404 Not Found';
}




