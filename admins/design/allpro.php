<?php
    $server="localhost";      
    $db_user="root";
    $db_password="";
    $db_name="store";

    $conn=new mysqli($server,$db_user,$db_password,$db_name);

    $select="SELECT * from products ";
 
    $result=$conn->query($select);

?>
 <div class="card shadow mb-4">
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <tr>
                                            <th>id</th>
                                            <th>Name</th>
                                            <th>count</th>
                                            <th>img</th>
                                            <th>price</th>
                                            <th>brand</th>
                                            <th>controls</th>
                                        </tr>
                                        <?php
                                            while($row=$result->fetch_assoc())
                                                { 
                                                    ?>
                                        
                                        <tr>
                                            <td><?php echo $row["id"] ?></td>
                                            <td><?php echo $row["name"] ?></td>
                                            <td><?php echo $row["count"] ?></td>
                                            <td><img src="img/<?php echo $row["image"]?>" style="width:50px;height:50px" ></td>
                                            <td><?php echo $row["price"] ?></td>
                                            <td>
                                                <?php 
                                                    $name_brand=$row["brand"];
                                                    $select_brand="SELECT * FROM brand where id='$name_brand'";
                                                    $result_brand=$conn->query($select_brand);
                                                    $row_brand=$result_brand->fetch_assoc();
                                                    echo $row_brand["name"];                                               
                                                    
                                                ?>
                                            </td>
                                            <td>
                                               <a href="?name=update&id=<?=$row["id"]?>"> <button class="btn btn-primary">UPDATE</button></a>
                                                <button class="btn btn-danger"><a>DELETE</a></button>
                                            </td> 
                                        </tr>
                                        <?php
                                                }
                                        ?>
                                </table>
                                <a href="?name=add"> <button class="btn btn-success">ADD PRODUCT</a>
                            </div>
                        </div>
</div>
                                   
 <!-- Footer -->
 <footer class="sticky-footer bg-white">
     <div class="container my-auto">
        <div class="copyright text-center my-auto">
          <span>Copyright &copy; Your Website 2020</span>
        </div>
    </div>
</footer>
<!-- End of Footer -->
