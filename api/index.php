<?php
ob_start();
header("Access-Control-Allow-Origin: *");
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');    // cache for 1 day
}

// Access-Control headers are received during OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");         

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
        header("Access-Control-Allow-Headers:        {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

    exit(0);
}

require_once "androidhelper.php";
$task = $_REQUEST['task'];
$helper = new AndroidHelper();

if($task == "login")
{
    echo $helper->login();
}
else if($task == "register")
{
    echo $helper->register();
}
else if($task == "getCategories")
{
    echo $helper->getCategories();
}
else if($task == "getProducts")
{
    echo $helper->getProducts();
}
else if($task == "process_order")
{
    echo $helper->process_order();
}
else if($task == "getOrders")
{
    echo $helper->getOrders();
}
?>