<?php
namespace Vtu\Controllers;
use Vtu\DTO\Methods;
use Vtu\DTO\LogDto;
use Vtu\Query\Login\Login;

$inputs = json_decode(file_get_contents("php://input"), True);
$meth = new Methods();
$dto = LogDto($inputs);
$newlog = new Login($dto,$meth);
$newlog->processLogin();
?>