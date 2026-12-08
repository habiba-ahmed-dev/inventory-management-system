<?php

    $server="localhost";      
    $db_user="root";
    $db_password="";
    $db_name="store";

    $conn=new mysqli($server,$db_user,$db_password,$db_name);
    
    $name=$_POST["name"];
    $price=$_POST["price"];
    $count=$_POST["count"];
    $brand=$_POST["brand"];
    $des=$_POST["des"];
    $category=$_POST["category"];
    $id=$_GET["id"];
    
    if($_FILES["image"]["error"]==0)
    {
    $img_name=$_FILES["image"]["name"];
    $img_temp=$_FILES["image"]["tmp_name"];
    $img_size=$_FILES["image"]["size"];

    $img_exp=explode(".",$img_name);
    $img_ext=end($img_exp);
    $extens=["jpg","png","gif","jpeg"];
    if(in_array($img_ext,$extends))
    {
        echo "image type error"; 
        exit();
    }
    if($img_size>3000000)
    {
        echo "file is too large"; 
        exit();
    }
    $new_name=time().rand().$img_name;
    move_uploaded_file($img_temp,"../img/$new_name");

    
    $update="UPDATE products SET name='$name',count='$count',img='$new_name',price='$price',brand='$brand',category='$category',des='$des'
    ,where id='$id'";
    }
    else 
    {
         $update="UPDATE products SET name='$name',count='$count',price='$price',brand='$brand',category=$category,des='$des'
    where id='$id'";
    }

    $conn->query($update);
    header("location:../product.php");
    
    ?>
