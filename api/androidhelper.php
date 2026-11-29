<?php
error_reporting(0);
date_default_timezone_set('Asia/Kolkata');

require_once "../inc/config.php";
require_once "../inc/dbhelper.php";


define("BASE_URL", "http://localhost/kleonlinebakery/");
 
class AndroidHelper
{
    function login()
    {
        $postdata   = file_get_contents("php://input");
        if($postdata)
        {
            $request            = json_decode($postdata);
            
            $mobileno           = $request->mobileno;
            $password           = $request->password;
            
            $db=new Database();
            $db->open();
            
            $sql    = "SELECT * FROM `users` WHERE `mobileno` ='".$mobileno."' and `password`='".$password."' and status = 1";
            $result = $db->query($sql);
            $row    = $db->fetchobject($result);
            
            if($row->id)
            {
                unset($row->password);
                
                return json_encode(array("status"=>"ok","msg"=>"Login Successfull","user"=>$row,"user_type"=>$user_type));
            }
            else
            {
                return json_encode(array("status"=>"error","msg"=>"Invalid Login Details"));   
            }            
        }
        else
        {
            return json_encode(array("status"=>"error","msg"=>"An error occured."));  
        } 
    }
    
    function register()
    {
        $postdata   = file_get_contents("php://input");
        if($postdata)
        {
            $request            = json_decode($postdata);
            
            $name               = $request->name;
            $mobileno           = $request->mobileno;
            $email              = $request->email;
            $address            = $request->address;
            $password           = $request->password;
            
            $db=new Database();
            $db->open();
            
            $sql    = "SELECT * FROM `users` WHERE `mobileno` = '".$mobileno."'";
            $result = $db->query($sql);
            
            if($db->num_of_rows($result))
            {
                return json_encode(array("status"=>"error","msg"=>"Mobile No. already registered."));
            }
            
            $sql= "INSERT INTO `users` (`id`, `name`, `mobileno`, `email`, `address`, `password`, `status`) 
                   VALUES (NULL, '".$name."', '".$mobileno."', '".$email."', '".$address."', '".$password."', 1);";
            $result = $db->query($sql);
            $id     = $db->insertID();
            if($id)
            {
                $sql    = "SELECT * FROM `users` WHERE `id` ='".$id."'";
                $result = $db->query($sql);
                $row    = $db->fetchobject($result);
                
                if($row->id)
                {
                    unset($row->password);
                }
                              
                return json_encode(array("status"=>"ok","msg"=>"Thanks for the registration. You can login now.","user"=>$row,));
            }
            else
            {
                return json_encode(array("status"=>"error","msg"=>"Something went wrong."));   
            }            
        }
        else
        {
            return json_encode(array("status"=>"error","msg"=>"An error occured."));  
        } 
    }
    
    function getCategories()
    {
        $postdata   = file_get_contents("php://input");
        if($postdata)
        {
            $request        = json_decode($postdata);
            
            $userid         = $request->userid;
            
            $db=new Database();
            $db->open();
            
            $sql    = "SELECT * FROM `categories` ORDER BY category_name ASC";
            $result = $db->query($sql);
            $categories = array();
            if($result)
            {
                while($row = $db->fetcharray($result))
                {
                    if(file_exists('../images/catimages/'.$row['image']) && $row['image'])
                    {
                        $row['image']  = BASE_URL.'images/catimages/'.$row['image'];
                    }
                    $categories[] = $row;
                }
                return json_encode(array("status"=>"ok","msg"=>"Categories Found","categories"=>$categories));
            }
            else
            {
                return json_encode(array("status"=>"error","msg"=>"Categories Not Found","categories"=>array()));   
            }
            
        }
        else
        {
            return json_encode(array("status"=>"error","msg"=>"Categories Not Found","categories"=>array(),));  
        }
    }
    
    function getProducts()
    {
        $postdata   = file_get_contents("php://input");
        if($postdata)
        {
            $request        = json_decode($postdata);
            
            $userid         = $request->userid;
            $category_id    = $request->category_id;
            
            $db=new Database();
            $db->open();
            
            $extraSQL = '';
            
            if($category_id!='')
            {
                $extraSQL .= ' AND a.category_id = '.$category_id;
            }
            
            $sql    = "SELECT a.* FROM `products` as a WHERE 1 ".$extraSQL." ORDER BY a.id DESC";
            $result = $db->query($sql);
            $products = array();
            if($result)
            {
                while($row = $db->fetcharray($result))
                {
                    if(file_exists('../images/productimages/'.$row['image']) && $row['image'])
                    {
                        $row['image']   = BASE_URL.'images/productimages/'.$row['image'];
                    }
                    $row['price']    = round($row['price'], 2);
                    $products[] = $row;
                }
                return json_encode(array("status"=>"ok","msg"=>"Products Found","products"=>$products));
            }
            else
            {
                return json_encode(array("status"=>"error","msg"=>"Products Not Found","products"=>array()));   
            }
            
        }
        else
        {
            return json_encode(array("status"=>"error","msg"=>"Products Not Found","products"=>array(),));  
        }
    }
    
    function process_order()
    {
        $postdata   = file_get_contents("php://input");
        if($postdata)
        {
            $request        = json_decode($postdata);
            
            $user_id	    = $request->user_id	;
            $total          = $request->total;
            $cart_items     = $request->cart_items;            
            
            $db=new Database();
            $db->open();
            
            if($cart_items)
            {
                $sql = "INSERT INTO `orders` (`id`, `user_id`, `total`, `created_date`, `status`) 
                        VALUES (NULL, '".$user_id."', '".$total."', '".date('Y-m-d H:i:s')."', '0');";
                $result     = $db->query($sql);
                $order_id   = $db->insertID();
                
                if($order_id)
                {
                    foreach($cart_items as $cart_item)
                    {
                        $sql = "INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `qty`, `price`) 
                                VALUES (NULL, '".$order_id."', '".$cart_item->id."', '".$cart_item->quantity."', '".$cart_item->price."');";
                        $db->query($sql);
                    }
                    
                    return json_encode(array("status"=>"ok","msg"=>"Thanks for the order. Your order id is ".$order_id,"order_id"=>$order_id,));
                }
            }
            else
            {
                return json_encode(array("status"=>"error","msg"=>"Order not placed."));
            }           
        }
        else
        {
            return json_encode(array("status"=>"error","msg"=>"An error occured."));  
        }
    }
    
    function getOrders()
    {
        $postdata   = file_get_contents("php://input");
        if($postdata)
        {
            $request    = json_decode($postdata);
            
            $user_id     = $request->user_id;
            
            $db=new Database();
            $db->open();
            
            $sql    = "SELECT a.*, b.name, b.mobileno, b.address FROM `orders` as a 
                       LEFT JOIN `users` as b ON a.user_id = b.id 
                       WHERE a.`user_id` = ".$user_id." ORDER BY a.id DESC";
            $result = $db->query($sql);
            $orders = array();
            if($result)
            {
                $status_array = array('0'=>'Order Received','1'=>'Shipped','2'=>'Delivered','3'=>'Cancelled');
                while($row = $db->fetcharray($result))
                {
                    if(file_exists('../images/productimages/'.$row['image']) && $row['image'])
                    {
                        $row['image']   = BASE_URL.'images/productimages/'.$row['image'];
                    }
                    $row['order_items'] = $this->getOrderItems($row['id']);
                    $row['status']      = $status_array[$row['status']];
                    $row['total']       = round($row['total'],2);
                    $orders[] = $row;
                }
                return json_encode(array("status"=>"ok","msg"=>"Orders Found","orders"=>$orders));
            }
            else
            {
                return json_encode(array("status"=>"error","msg"=>"Orders Not Found","orders"=>array()));   
            }
            
        }
        else
        {
            return json_encode(array("status"=>"error","msg"=>"Orders Not Found","orders"=>array(),));  
        }
    }
    
    function getOrderItems($order_id)
    {
        $db=new Database();
        $db->open();
        
        $sql    = "SELECT a.*, b.product_name FROM `order_items` as a
                   LEFT JOIN products as b ON a.product_id = b.id  
                   WHERE a.`order_id` = ".$order_id;
        $result = $db->query($sql);
        $order_items = array();
        while($row = $db->fetcharray($result))
        {
            $order_items[] = $row;
        }
        return $order_items;
    }
}
?>