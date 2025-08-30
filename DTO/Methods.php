<?php
namespace Vtu\DTO;

class Methods{
    //For sting data
    public function cleanData($data){
        return trim(htmlspecialchars(strtolower($data)));
    }
    //For password
    public function validatePassword($pass){
        if(strlen($pass) >= 8){
            return password_hash($pass, PASSWORD_BCRYPT);
        }
        else{
            return "failed";
        }
    }
    //For verified password (login)
    public function verifyPassword($pass){
        if(strlen($pass) >= 8){
            $hashpass= password_hash($pass, PASSWORD_BCRYPT);
            $check= password_verify($pass, $hashpass);
            if($check){
                return "success";
            }
            else{
                return "failed";
            }
        }
        else{
            return "failed";
        }
    }
    //For otp
    public function genOtp(){
        $time = strtotime(date("Y-m-d H-i-s"));
        $hash = crc32($time);
        return substr($hash,0,6);
    }
    //For user agent
    public function validateUseragent($useragent){
        return md5($useragent);
    }
    //for username
    public function generateUsername($email="", $fname=""){
        $fname = trim(htmlspecialchars(strtolower($fname)));
        $fname = str_replace(" ","", $fname);
        $fname = str_replace("_","", $fname);
        $nownow = strtotime(date("Y-m-d H:i:s"));
        $hasho = md5($nownow.$email.$fname);
        $hasharith = crc32($hasho);
        $user = substr($fname, 0, 4);
        $hashoused = substr($hasharith, 0, 4);
        $usernameGenerated = $user.$hashoused;
        return $usernameGenerated;
    }
    public function sendEmailOTP($otp, $recipient, $name){

    }
}
?>