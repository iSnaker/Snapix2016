<?php
	//
	$rawReq = file_get_contents('php://input');
	$req = json_decode($rawReq);
	$database = "snapixru_ant";
	$db = mysql_connect('localhost','snapixru_ant','111111') or die("Could not connect: " . mysql_error());
	mysql_select_db($database, $db);
	
	mysql_query("SET NAMES 'cp1251'");
	mysql_query("SET CHARACTER SET 'cp1251'");
    mysql_query("SET SESSION collation_connection = 'cp1251'");
    //
    //
    function getAllItems() {
	    mysql_query("SET NAMES 'utf8'");
	    mysql_query("SET CHARACTER SET 'utf8'");
	    mysql_query("SET SESSION collation_connection = 'utf8'");
	    //
	    $ResultCategories = mysql_query("SELECT * FROM `categories`");
	    $ResultSubCategories = mysql_query("SELECT * FROM `subcategories`");
	    $ResultItems = mysql_query("SELECT * FROM `items`");
	    $ResultHealth = mysql_query("SELECT * FROM `health`");
	    //
	    if ((!$ResultCategories) || (!$ResultSubCategories) || (!$ResultItems)){
	        echo 'ERROR MATHAFAKA'.mysql_error(); 
	        break;
	    } else {
	        $i = 0;
	        //
	        while ($row = mysql_fetch_object($ResultItems)) {
	            //
	            $json['data']['items'][$i] = $row;
	            //
	            $i++;
	        }
	        //
	        $i=0;
	        while ($row = mysql_fetch_object($ResultCategories)){
	            $json['data']['categories'][$i] = $row;
	            $i++;
	        }
	        //
	        $i=0;
	        while ($row = mysql_fetch_object($ResultSubCategories)){
	            $json['data']['subcategories'][$i] = $row;
	            $i++;
	        }
	        //
	        $i=0;
	        while ($row = mysql_fetch_object($ResultHealth)){
	            $json['data']['health'][$i] = $row;
	            $i++;
	        }
	        //
	        $json['response'] = 'OK';
	        header('Content-type: application/json');
	        print json_encode($json);
	    }
	}
	//
	function addItems($data){
	    $addOrderQuery = mysql_query("INSERT INTO `items` (category_id, 
	                                       subcategory_id, 
	                                       name, 
	                                       year, 
	                                       health, 
	                                       price, 
	                                       count,
	                                       comment, 
	                                       date_created,
	                                       date_updated,
	                                       images,
	                                       visible) values('$data->category_id', 
	                                                       '$data->subcategory_id', 
	                                                       '$data->name', 
	                                                       '$data->year', 
	                                                       '$data->health', 
	                                                       '$data->price', 
	                                                       '$data->count', 
	                                                       '$data->comment', 
	                                                       NOW(), 
	                                                       NOW(), 
	                                                       './img/$data->images', 
	                                                       '$data->visible')");
	    if ($addOrderQuery){
	            $json['response'] = 'OK';} else {
	             $json['response'] = 'SOME ERROR ACCURED'.mysql_error();  
	            }
	        header('Content-type: application/json');                                                       
	    print json_encode($json);
	}
	//
	switch ($req->request) {
	    case 'getAllItems':{
	        getAllItems();
	        break;
	    }
	    //
	    case 'addItems':{
        	$data = $req->addItems;
	        addItems($data);
	        break;
	    }
	    //

	    default:{
	        $response['response'] = 'WRONG_REQUEST';
	        print json_encode($response);
	    }
	}

?>