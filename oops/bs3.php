<?php
class math
{
    public function add($num1, $num2)
    {
        echo $num1 + $num2;
    }
    public function sub($num1, $num2)
    {
        echo $num1 - $num2;
    }
    public function multiply($num1, $num2)
    {
        echo $num1 * $num2;
    }
    public function div($num1, $num2)
    {
        echo $num1 / $num2;
    }
}
$methods = get_class_methods("math");
$obj = new math();
echo "add:";
$obj->add(10, 10);
echo "<br>";
echo "sub:";
$obj->sub(10, 5);
echo "<br>";
echo "multiply:";
$obj->multiply(10, 10);
echo "<br>";
echo "div:";
$obj->div(10, 10);
