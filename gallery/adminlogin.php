<?php

session_start();

ini_set("display_errors", 1);
error_reporting(-1);

$ct = new mysqli("localhost", "root", "Root@123", "gallery");

if ($ct->connect_error) {
    die("Connection Failed : " . $ct->connect_error);
}

if (isset($_POST["submit"])) {

    $username = trim($_POST["username"]);

    $password = trim($_POST["password"]);
    $sql = "SELECT * FROM admin WHERE username=?";
    $stmt = $ct->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (trim($password) == trim($row["password"])) {
            $_SESSION["admin_id"] = $row["id"];
            $_SESSION["admin_name"] = $row["name"];
            header("Location:admindashboard.php");
            exit();
        } else {
            echo "Invalid Password";
        }
    } else {
        echo "Invalid Username";
    }
}

?>

<form method="POST">
    <table>
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="submit" value="Login">
            </td>
        </tr>
    </table>
</form>
<a href="cusreg.php">back</a>