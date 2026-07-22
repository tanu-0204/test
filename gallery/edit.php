<?php
session_start();

ini_set("display_errors", 1);
error_reporting(-1);

if (!isset($_SESSION["admin_id"])) {
    header("Location:adminlogin.php");
    exit();
}

$ct = new mysqli("localhost", "root", "Root@123", "gallery");

if ($ct->connect_error) {
    die("Connection Failed : " . $ct->connect_error);
}

if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $dob = $_POST["dob"];
    $phone = $_POST["phone"];
    $status = $_POST["status"];

    $sql = "UPDATE customer SET name=?,email=?,dob=?,phone=?,status=? WHERE id=?";

    $stmt = $ct->prepare($sql);
    $stmt->bind_param("sssisi",$name,$email,$dob,$phone,$status,$id);

    if ($stmt->execute()) {
        header("Location:admindashboard.php");
        exit();
    } else {
        echo "Update Failed";
    }
}

$id = $_GET["id"];

$sql = "SELECT * FROM customer WHERE id=?";
$stmt = $ct->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

?>
<form method="POST">

    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
    <table border="1" cellpadding="10">

        <tr>
            <td>Name</td>
            <td>
                <input type="text"
                    name="name" value="<?php echo $row["name"]; ?>" required>
            </td>
        </tr>
        <tr>
            <td>Email</td>
            <td>
                <input type="email" name="email" value="<?php echo $row["email"]; ?>" required>
            </td>
        </tr>
        <tr>

            <td>DOB</td>
            <td>
                <input type="date" name="dob" value="<?= $row["dob"]; ?>" required>
            </td>
        </tr>
        <tr>
            <td>Phone</td>
            <td>
                <input type="text" name="phone" value="<?= $row["phone"]; ?>" required>
            </td>
        </tr>
        <tr>
            <td>Status</td>

            <td>

                <select name="status">
                    <option value="Enable" <?php echo ($row["status"] == "Enable") ? "selected" : ""; ?>>Enable </option>
                    <option value="Disable" <?php echo ($row["status"] == "Disable") ? "selected" : ""; ?>> Disable</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="update" value="Update">
            </td>

        </tr>

    </table>

</form>
<br>
<a href="admindashboard.php">Back</a>
