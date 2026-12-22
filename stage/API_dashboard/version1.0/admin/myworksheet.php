<?php
$obj=new stdClass();
include_once '../config/core.php';
$inputData = getInputs();
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
include_once '../objects/retailer.php';
$retailer = new Retailer($db);

$query = mysqli_query($link,"SELECT 
    orders.`token`,
    shop.`name` AS shop_name,
    shop.`token` AS shop_token
FROM orders 
INNER JOIN shop ON orders.shop_token = shop.`token` 
WHERE orders.sales_rep_token = '43109763'");
  $data = mysqli_fetch_array($query);
 
 var_dump($data);
?>