<?php
ini_set("display_errors", 1);
error_reporting(-1);

$ct = new mysqli("localhost", "root", "Root@123", "gallery");
if ($ct->connect_error) {
    die("connection failed:" . $ct->connect_error);
} else {
    echo "Database connected successfully<br>";
}
if (isset($_POST["submit"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $dob = trim($_POST["dob"]);
    $phone = trim($_POST["phone"]);

     $hashedpassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = " INSERT into customer(name,email,password,dob,phone)values(?,?,?,?,?)";
    $stmt = $ct->prepare($sql);
    $stmt->bind_param("ssssi", $name, $email, $hashedpassword, $dob, $phone);
    if($stmt->execute()){
        echo "registration successfully";
        header("Location:cuslogin.php");
    }else{
        echo "registration failed";
    }  
}

?>
<form method="POST" autocomplete="off">
    <table>
        <tr>
            <td>name</td>
            <td><input type="text" name="name" required></td>
        </tr>
        <tr>
            <td>email</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td>password</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td>dob</td>
            <td><input type="date" name="dob" required></td>
        </tr>
        <tr>
            <td>phone</td>
            <td><input type="tel" name="phone" required></td>
        </tr>
        <tr>
            <td><input type="submit" name="submit" value="register"></td>
        </tr>
    </table> 
<a href="cuslogin.php">Already have an customer account?</a><br><br>
<a href="adminlogin.php">Admin login</a>
</form>