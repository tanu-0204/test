<?php

function replace($string, $find, $replace)
{
    $text=str_replace($string,$find,$replace);
    return $text;
   
    
}
$res = replace("hello","hi","hello world");
echo $res;
?>



