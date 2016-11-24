<?php

$rawReq = file_get_contents('php://input');
$req = json_decode($rawReq);

    $database = "zolotieruki";
    $db = mysql_connect('localhost','root','') or die("Could not connect: " . mysql_error());
    mysql_select_db($database, $db);
    mysql_query("SET NAMES 'cp1251'");
    mysql_query("SET CHARACTER SET 'cp1251'");
    mysql_query("SET SESSION collation_connection = 'cp1251'");
    
function getAllServices(){
    mysql_query("SET NAMES 'utf8'");
    mysql_query("SET CHARACTER SET 'utf8'");
    mysql_query("SET SESSION collation_connection = 'utf8'");
    //
    $ResultGroupServices = mysql_query("SELECT * FROM `group_services`");
    $ResultServices = mysql_query("SELECT * FROM `services`");
    //
    if ((!$ResultGroupServices) || (!$ResultServices)){
        echo 'ERROR MATHAFAKA'.mysql_error(); 
        break;
    } else {
        $i = 0;

        $DresultServices = array();
        //
        while ($row = mysql_fetch_object($ResultServices)) {
            //
            $json['data']['services'][$i] = $row;
            //
            $i++;
        }
        //
        $i=0;
        while ($row = mysql_fetch_object($ResultGroupServices)){
            $json['data']['group_services'][$i] = $row;
            $i++;
        }
        
        $json['response'] = 'OK';
        header('Content-type: application/json');
        print json_encode($json);
    }
}

function getAllOrders()
{
    $result       = mysql_query("SELECT * FROM `orders`");
    $orderDetails = mysql_query("SELECT * FROM `client_orders`");
    
    if ((!$result) || (!$orderDetails)){
        echo 'ERROR MATHAFAKA'.mysql_error(); break;
    }
    else{
        $i = 0;
        
        $Dresult = array();

        while ($row = mysql_fetch_object($orderDetails)) {
            $Dresult[] = $row;
        }
        
       // print_r($Dresult);  
        
        while ($row = mysql_fetch_object($result))
        {
            $json['orders'][$i]['id'] = $row->id;
            $json['orders'][$i]['client_name'] = $row->client_name;
            $json['orders'][$i]['order_status'] = $row->order_status;
            $json['orders'][$i]['client_status'] = $row->client_status;
            $json['orders'][$i]['address'] = $row->address;              
            $json['orders'][$i]['date_created'] = $row->date_created;
            $json['orders'][$i]['date_order'] = $row->date_order;
            $json['orders'][$i]['express_order'] = $row->express_order;            
            $json['orders'][$i]['comment'] = $row->comment;       
            $json['orders'][$i]['approved'] = $row->approved;   
            $json['orders'][$i]['client_phone'] = $row->client_phone;
            $json['orders'][$i]['order_details'] = '';
                        
            for ($j =0; $j < count($Dresult); $j++ )
            {
                if ($row->id == $Dresult[$j]->order_number){
                  $json['orders'][$i]['order_details'][] = $Dresult[$j];
                }            
            }
                
            $i++;

        }
        
        $json['response'] = 'OK';
        header('Content-type: application/json');
        print json_encode($json);
    }
}

function addOrders($data){
    $express = '0';
    if ($data->express_order == 'off') { $express = 1; }
    
    $addOrderQuery = mysql_query("INSERT INTO `orders` (client_name, 
                                       order_status, 
                                       client_status, 
                                       address, 
                                       date_created, 
                                       date_order, 
                                       client_phone,
                                       express_order, 
                                       comment) values('$data->client_name', 
                                                       '$data->order_status', 
                                                       '$data->client_status', 
                                                       '$data->address', 
                                                       NOW(), 
                                                       '$data->date_order', 
                                                       '$data->client_phone',
                                                       '$express', 
                                                       '$data->comment')");
    if ($addOrderQuery){
            $json['response'] = 'OK';} else {
             $json['response'] = 'SOME ERROR ACCURED'.mysql_error();  
            }
        header('Content-type: application/json');                                                       
    print json_encode($json);
}

function updateOrders($data){
    
    $express = '0';
    if ($data->express_order) { $express = 1; }
    
    $updateOrdersQuery = mysql_query("UPDATE `orders` SET client_name = '$data->client_name', 
                                                          order_status='$data->order_status', 
                                                          client_status='$data->client_status', 
                                                          address='$data->address', 
                                                          date_order='$data->date_order', 
                                                          express_order='$data->express_order', 
                                                          client_phone='$data->client_phone',
                                                          comment='$data->comment' WHERE id='$data->id'");
    if ($updateOrdersQuery){
            $json['response'] = 'OK';} else {
             $json['response'] = 'SOME ERROR ACCURED'.mysql_error();  
            }
        header('Content-type: application/json');                                                       
    print json_encode($json);
}

function deleteOrders($ordersArray){
    
}



switch ($req->request) {
    case 'get_all_orders':{
        getAllOrders();
        break;
    }
    
    case 'update_orders':{
        $data = $req->updateOrdersData;
        updateOrders($data);
        break;
    }
    
    case 'add_new_order':{
        $data = $req->addOrderData;
        addOrders($data);
        break;
    }
    
    case 'get_all_services':{
        print(getAllServices());
        break;
    }
    
    default:{
        $response['response'] = 'WRONG_REQUEST';
        print json_encode($response);
    }
}



?>