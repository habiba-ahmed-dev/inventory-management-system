<?php
    $server="localhost";      
    $db_user="root";
    $db_password="";
    $db_name="store";

    $conn=new mysqli($server,$db_user,$db_password,$db_name); 

    
?>
<form action="func/do_add.php" method="post" enctype="multipart/form-data">
<div class="form_group">
        <label for="name" style="font-weight:blod;">PRODUCT NAME : </label>
        <input type="text" name="name" class="form-control">
    </div>
    <div class="form_group">
        <label for="price" style="font-weight:blod;"> PRICE : </label>
        <input type="number" name="price" class="form-control">
    </div>
    <div class="form_group">
        <label for="count" style="font-weight:blod;"> COUNT : </label>
        <input type="number" name="count" class="form-control">
    </div>
    <div class="form_group">
        <label for="image" style="font-weight:blod;"> IMAGE : </label>
        <input type="file" name="image">
    </div>
    <div class="form_group">
        <label for="category" style="font-weight:blod;"> CATEGORY : </label>
        <select name="category" id="" class="form-control">
        <?php 
            $name_category=$row["category"];
            $select_category="SELECT * FROM cat ";
            $result_category=$conn->query($select_category); 
            while($row_category=$result_category->fetch_assoc())
            {?>
                 <option value="<?= $row_category["id"];?>"><?= $row_category["name"];?></option>
                 <?php
            };
        ?> 
        </select>
    </div>
    <div class="form_group">
        <label for="brand" style="font-weight:blod;"> BRAND : </label>
        <select name="brand" id="" class="form-control">
        <?php 
            $name_brand=$row["brand"];
            $select_brand="SELECT * FROM brand ";
            $result_brand=$conn->query($select_brand); 
            while($row_brand=$result_brand->fetch_assoc())
            {?>
                 <option value="<?= $row_brand["id"];?>">
                    <?= $row_brand["name"];?>
                </option>
                 <?php
            };
        ?> 
           
        </select>
    </div>
    <div class="form_group">
        <label for="des" style="font-weight:blod;"> DESCRIBTION : </label>
        <textarea name="des" style="height:100px;" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-success form-control"> ADD PRODUCT</button>
</form>
