<?php
namespace Vtu\DTO;

class RegDto{
    public string $email;
    public string $fullname;
    public string $username;
    public string $country;
    public string $number;
    public string $dob;
    public string $password;
    public string $cpassword;
    public function __construct(array $dataIn){
        $allproperty = get_object_vars($this);
        foreach($allproperty as $key=>$value){
            $this->$key=isset(dataIn[$key]) ? $dataIn[$key]:"";
        }
    }
}
?>