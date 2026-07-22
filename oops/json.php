<?php
ini_set("display_errors",1);
error_reporting(-1);

if (isset($_POST["submit"])) {
    $choice = $_POST["choice"];

    $emp = [
        "name" => "tanu",
        "age" => 21,
        "city" => "chennai"
    ];
    $emp2='{"name":"tanushree","age":21,"city":"banglore"}';

    if ($choice == "encode") {
        $json=json_encode($emp);
        echo $json;
    }
    else{
        
        $json2=json_decode($emp2,true);
        print_r($json2);
    }
}
?>
<form method="POST">
    <table>
    <tr>
        <td>choose encode/decode</td>
        <td><input type="text" name="choice"></td>
    </tr>
    <tr>
        <td><input type="submit" name="submit" value="submit"></td>
    </tr>
    <table>
</form>