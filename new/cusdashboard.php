<?php

session_start();

ini_set("display_errors", 1);
error_reporting(-1);

if (!isset($_SESSION["customer_id"])) {
    header("Location:cuslogin.php");
    exit();
}

$ct = new mysqli("localhost", "root", "Root@123", "gallery");

if ($ct->connect_error) {
    die("Connection Failed");
}

$id = $_SESSION["customer_id"];

$sql = "SELECT * FROM image WHERE customer_id=?";
$stmt = $ct->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

?>
<style>
    .gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .image {
        border: 1px solid black;
        padding: 10px;
    }

    .image img {
        width: 200px;
        height: 200px;
        object-fit: cover;
    }
</style>
    <h2>Welcome <?php echo $_SESSION["customer_name"]; ?></h2>

    <a href="logout.php">Logout</a>

    <br><br>

    <form method="POST" action="upload.php" enctype="multipart/form-data">

        <table border="1" cellpadding="10">

            <tr>
                <td>Select Image:<input type="file" name="image" required></td>
            </tr>

            <tr>
                <td><input type="submit" name="upload" value="Upload"></td>
            </tr>

        </table>

    </form>

    <br><br>
<h2>My Gallery</h2>

<div class="gallery">

<?php

while($row=$result->fetch_assoc())
{
    echo "<div class='image'>";
    echo "<img src='".$row["image_path"]."'>";
    echo "</div>";
}

?>

</div>