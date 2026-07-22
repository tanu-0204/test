<?php

session_start();

ini_set("display_errors",1);
error_reporting(-1);

if(!isset($_SESSION["customer_id"]))
{
    header("Location:cuslogin.php");
    exit();
}

$ct=new mysqli("localhost","root","Root@123","gallery");

if(isset($_POST["upload"]))
{
    $customer_id=$_SESSION["customer_id"];

    $filename=$_FILES["image"]["name"];
    $tmpname=$_FILES["image"]["tmp_name"];

    $extension=strtolower(pathinfo($filename,PATHINFO_EXTENSION));

    $allowed=array("jpg","jpeg","png");

    if(in_array($extension,$allowed))
    {
        $newname=time()."_".$filename;

        $path="uploads/".$newname;

        if(move_uploaded_file($tmpname,$path))
        {
            $sql="INSERT INTO image(customer_id,image_path) VALUES(?,?)";
            $stmt=$ct->prepare($sql);
            $stmt->bind_param("is",$customer_id,$path);

            if($stmt->execute())
            {
                header("Location:cusdashboard.php");
                exit();
            }
            else
            {
                echo "Database Error";
            }
        }
        else
        {
            echo "Image Upload Failed";
        }
    }
    else
    {
        echo "Only JPG, JPEG, PNG files are allowed.";
    }
}


?>
<a href="logout.php"></a>