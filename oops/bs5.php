<?php
ini_set("display_errors", 1);
error_reporting(-1);


class user1{
    public $username="tanu";
    public function setusername(){
      echo $this->username;
    }
}
$user=new user1();
$user->setusername();

 
?>