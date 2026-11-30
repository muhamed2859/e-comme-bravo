<?php
include "layout/sidebar.php" ;

if(! isset($_GET['user'])){
    include "views/users/view.php";
}elseif($_GET['user'] =='add'){
     include "views/users/add.php";
}
elseif($_GET['user'] =='edit'){
     include "views/users/edit.php";
}


include "layout/footer.php" ;
?>

