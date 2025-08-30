<?php
namespace Vtu\Command;
use Vtu\DTO\Methods;
use Vtu\DTO\RegDto;
use OpenApi\Annotations as OA;
/**
 * @OA\Post(
 *       path="/register",
 *       summary="This endpoint will register new user",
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
 *           description="Sucessfully register"        
 *       )
 * )
 */
include($_SERVER["DOCUMENT_ROOT"]."/Schema/config.php");
include($_SERVER["DOCUMENT_ROOT"]."/Schema/tables.php");

class Register{
    private Methods $method;
    private Methods $regdto;

    public function __construct(RegDto $valueIn,Methods $methodUse){
        $this->method=$valueIn;
        $this->regdto=$methodUse;
    }
    public function processRegister(){
        $emailtouse=$this->method->cleanData($this->regdto->email);
        $fullnametouse=$this->method->cleanData($this->regdto->fullname);
        $usernametouse=$this->method->cleanData($this->regdto->username);
        $countrytouse=$this->method->cleanData($this->regdto->country);
        $numbertouse=$this->method->cleanData($this->regdto->phone_number);
        $dobtouse=$this->method->cleanData($this->regdto->dob);
        $passtouse=$this->method->validatePassword($this->regdto->password);
        $cpasstouse=$this->method->validatePassword($this->regdto->cpassword);
        $otptouse = $this->method->genOtp();

        try{
            if(empty($emailtouse) || empty($fullnametouse) || empty($usernametouse) || empty($countrytouse) || empty($numbertouse) || empty($dobtouse)|| empty($passtouse)){
                http_response_code(400);
                echo json_encode(array("status"=>"failed","response"=>"fill all require data"), JSON_PRETTY_PRINT);
                $CON= null;
                exit;
            }
            else{
                //check email if already exist
                $checkEmail=$CON->prepare("SELECT EMAIL_COLUMN FROM DT_BASE WHERE email=:em");
                $checkEmail->bindParam(":em", $emailtouse, PDO::PARAM_STR);
                $checkEmail->execute();
                if($checkEmail->rowCount() > 0){
                    http_response_code(409);
                    echo json_encode(array("status"=>"failed","response"=>"email already exist"), JSON_PRETTY_PRINT);
                    $CON= null;
                    $checkEmail= null;
                    exit;
                }
                else{
                    //check username if already exist
                    $checkUsername=$CON->prepare("SELECT username FROM DT_BASE WHERE username=:um");
                    $checkUsername->bindParam(":um", $usernametouse, PDO::PARAM_STR);
                    $checkUsername->execute();
                    if($checkUsername->rowCount() > 0){
                        http_response_code(409);
                        echo json_encode(array("status"=>"failed","response"=>"username already exist"), JSON_PRETTY_PRINT);
                        $CON= null;
                        $checkUsername= null;
                        exit;
                    }
                    else{
                        //check phone number if already exist
                        $checkPhonenumber=$CON->prepare("SELECT phone_number FROM DT_BASE WHERE phone_number=:pn");
                        $checkPhonenumber->bindParam(":pn", $numbertouse, PDO::PARAM_STR);
                        $checkPhonenumber->execute();
                        if($checkPhonenumber->rowCount() > 0){
                            http_response_code(409);
                            echo json_encode(array("status"=>"failed","response"=>"phone number already exist"), JSON_PRETTY_PRINT);
                            $CON= null;
                            $checkPhonenumber= null;
                            exit;
                        }
                        else{
                            //check if password is less than 8 character
                            if($passtouse === "failed"){
                            http_response_code(400);
                            echo json_encode(array("status"=>"failed","response"=>"password must not less than 8"), JSON_PRETTY_PRINT);
                            exit;
                            }
                            else{
                                //check if password match
                                if($passtouse !== $cpasstouse){
                                    http_response_code(400);
                                    echo json_encode(array("status"=>"failed","response"=>"password does not match"), JSON_PRETTY_PRINT);
                                    exit;
                                }
                                else{
                                    //check if username is empty
                                    if($usernametouse ==='' || $usernametouse =='' || $usernametouse ===null || empty($usernametouse)){
                                        $usernametosave = $this->method->generateUsername($emailtouse, $fullnametouse);
                                    }
                                    else{
                                        $usernametosave = $usernametouse;
                                        $profiletouse=$usernametosave;
                                    }
                                    $reg=$CON->prepare("INSERT INTO DT_BASE(email,fullname,username,country,phone_number,dob,password,otp,profile)
                                    VALUE(:em,:fm,:um,:co,:pn,:do,:pw,:ot,:pf)");
                                    $reg->bindParam(":em",$emailtouse, PDO::PARAM_STR);
                                    $reg->bindParam(":fm",$fullnametouse, PDO::PARAM_STR);
                                    $reg->bindParam(":um",$usernametosave, PDO::PARAM_STR);
                                    $reg->bindParam(":co",$countrytouse, PDO::PARAM_STR);
                                    $reg->bindParam(":pn",$numbertouse, PDO::PARAM_STR);
                                    $reg->bindParam(":do",$dobtouse, PDO::PARAM_STR);
                                    $reg->bindParam(":pw",$passtouse, PDO::PARAM_STR);
                                    $reg->bindParam(":ot",$otptouse, PDO::PARAM_STR);
                                    $reg->bindParam(":pf",$profiletouse, PDO::PARAM_STR);
                                    $reg->execute(); 
                                
                                    if($reg){
                                        //send email verification otp
                                        $newMethod->sendEmailOTP($otptouse, $emailtouse, $fullnametouse);
                                        http_response_code(200);
                                        echo json_encode(array("status"=>"success", "response"=>"Registration successful"), TRUE);
                                        $reg = null;
                                        $CON = null;
                                        exit;
                                    }
                                    else{
                                        http_response_code(401);
                                        echo json_encode(array("status"=>"failed", "response"=>"failed to register"), TRUE);
                                        $reg = null;
                                        $CON = null;
                                        exit;
                                    }
                                }
                            }  
                        }
                    }
                }
            }
        }
        catch(Exception $e){
            http_response_code(500);
            echo json_encode(array("status"=>"failed", "response"=>$e->getMessage()), TRUE);
        }
    }
}
?>