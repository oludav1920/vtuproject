<?php
namespace Vtu\DTO;

class LogDto{
    public string $email;
    public string $password;
    public function __construct(array $dataIn){
        $allproperty = get_object_vars($this);
        foreach($allproperty as $key=>$value){
            $this->$key=isset(dataIn[$key]) ? $dataIn[$key]:"";
        }
    }
}
?>
