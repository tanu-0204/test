<?php
class user{
    public function name($action,$num1,$num2){
        if($action=="add"){
        $add=$num1+$num2;
        echo $add;
        }
        elseif($action=="sub"){
            $sub=$num1-$num2;
            echo $sub;
        }
        else{
            echo "invalid";
        }

    }
}
    $obj=new user();
  
        $obj->name("add",11,10);


?>