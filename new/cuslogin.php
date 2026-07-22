<?php
session_start();

ini_set("display_errors",1);
error_reporting(-1);

$ct = new mysqli("localhost","root","Root@123","gallery");

if($ct->connect_error){
    die("Connection Failed : ".$ct->connect_error);
}

if(isset($_POST["submit"])){

    $name = trim($_POST["name"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM customer WHERE name=?";
    $stmt = $ct->prepare($sql);
    $stmt->bind_param("s",$name);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if(password_verify($password,$row["password"])){

            if($row["status"] == "disable"){
                echo "Waiting for Admin Approval.";

            }
            else{

                $_SESSION["customer_id"] = $row["id"];
                $_SESSION["customer_name"] = $row["name"];

                header("Location: cusdashboard.php");
                exit();

            }

        }
        else{

            echo "Invalid Password.";
        }

    }
    else{
        echo "Invalid Username.";

    }
}
?>

<form method="POST">

<table>

<tr>
    <td>Name</td>
    <td><input type="text" name="name" required></td>
</tr>

<tr>
    <td>Password</td>
    <td><input type="password" name="password" required></td>
</tr>

<tr>
    <td>
        <input type="submit" name="submit" value="Login">
    </td>
</tr>

</table>

<a href="cusreg.php">Don't have an account?</a>

</form>