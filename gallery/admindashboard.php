<?php

session_start();

ini_set("display_errors",1);
error_reporting(-1);

if(!isset($_SESSION["admin_id"]))
{
    header("Location:adminlogin.php");
    exit();
}

$ct = new mysqli("localhost","root","Root@123","gallery");

if($ct->connect_error)
{
    die("Connection Failed");
}

$sql = "SELECT customer.*, GROUP_CONCAT(image.id) AS gallery_id
FROM customer
LEFT JOIN image
ON customer.id=image.customer_id
GROUP BY customer.id";

$result = $ct->query($sql);

?>


<h2>Welcome Admin</h2>

<a href="logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Customer ID</th>
    <th>Gallery ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>DOB</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

while($row=$result->fetch_assoc())
{
    echo "<tr>";

    echo "<td>".$row["id"]."</td>";

    if($row["gallery_id"]=="")
    {
        echo "<td>No Image</td>";
    }
    else
    {
        echo "<td>".$row["gallery_id"]."</td>";
    }

    echo "<td>".$row["name"]."</td>";
    echo "<td>".$row["email"]."</td>";
    echo "<td>".$row["dob"]."</td>";
    echo "<td>".$row["phone"]."</td>";
    echo "<td>".$row["status"]."</td>";

    echo "<td>";
    echo "<a href='edit.php?id=".$row["id"]."'>Edit</a> ";
    echo "<a href='delete.php?id=".$row["id"]."' onclick=\"return confirm('Are you sure?')\">Delete</a>";
    echo "</td>";

    echo "</tr>";
}

?>

</table>

</body>
</html>