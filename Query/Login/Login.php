<?php
namespace Vtu\Command;
use Vtu\DTO\Methods;
use Vtu\DTO\RegDto;
use OpenApi\Annotations as OA;
/**
 * @OA\Post(
 *       path="/login",
 *       summary="This endpoint will login user",
 *       @OA\RequestBody(
 *           required=true,
 *           @OA\JsonContent(
 *               required={"email", "fullname"},
 *               @OA\Property(property="email", type="string", example="johndeo@gmail.com"),
 *               @OA\Property(property="fullname", type="string", emaple="John Doe")
 *           )
 *       ),
 *       @OA\Response(
 *           response=200,
 *           description="Sucessfully login"        
 *       )
 * )
 */
include($_SERVER["DOCUMENT_ROOT"]."/Schema/config.php");
include($_SERVER["DOCUMENT_ROOT"]."/Schema/tables.php");

class Login{
    private Methods $method;
    private LogDto $logdto;

    public function __construct(LogDto $valueIn,Methods $methodUse){
        $this->method=$valueIn;
        $this->logdto=$methodUse;
    }
    public function processRegister(){
        $emailtouse=$this->method->Cleandata($this->logdto->email);
        $password=$this->method-Cleandata($this->logdto->password);

        try{}
        catch(Exception $e){
            http_response_code(500);
            echo json_encode(array("status"=>"failed","response"=>$e->getMessage()),TRUE);
        }
    }
}
?>