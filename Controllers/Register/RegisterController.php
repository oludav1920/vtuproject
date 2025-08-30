<?php
namespace Vtu\Controller;
use Vtu\DTO\Methods;
use Vtu\DTO\RegDto;
use Vtu\Command\Register\Register;

$inputs = json_decode(file_get_contents("php://input"), True);
$meth = new Methods();
$dto = RegDto($inputs);
$newreg = new Register($dto,$meth);
$newreg->processRegister();
?>