<?php
include "layout/sidebar.php" ;


if(! isset($_GET['products'])){
    include "views/products/view.php";
}elseif($_GET['products'] == 'add'){
       include "views/products/add.php";
}
elseif($_GET['products'] == 'edit'){
       include "views/products/edit.php";
}
            

include "layout/footer.php" ;
?>