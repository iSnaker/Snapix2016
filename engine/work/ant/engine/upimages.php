<?php 

   move_uploaded_file($_FILES["images"]["tmp_name"], "images/".$_FILES["photo"]["name"]); 
   echo "images/".$_FILES["photo"]["name"];
?>