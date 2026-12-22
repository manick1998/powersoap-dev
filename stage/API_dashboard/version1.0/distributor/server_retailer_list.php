<?php
## Read value
$draw        = $_POST['draw'];
$rowStart    = $_POST['start'];
$rowperpage  = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName1 = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value'];
## oops conncetivity
$obj=new stdClass();
include_once '../config/core_distributor.php';
$inputData = getInputs();
if($_GET['v_id'] == $verification_code){
    include_once '../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    include_once '../objects/retailer_distributor.php';
    $retailer = new Retailer($db);
    $retailer->distributor_token = $_GET['dist_id'];
    $unit_token = $_GET['unitToken'];
    $retailer->unitToken = $unit_token;

    $unitQuery = "";
     if($unit_token!=""){
        $unitQuery = "AND `shop_mapping`.`unit_token` = '".$unit_token."'";
    }
 $retailer->unitQuery = $unitQuery;
    # Search 
    $searchQuery = " ";
    if($searchValue != ''){
        $searchQuery = " AND ( 
        `shop`.`retail_code` LIKE '%$searchValue%' OR
        `shop`.`name` LIKE '%$searchValue%' OR
        `shop__type`.`name` LIKE '%$searchValue%' OR
        `shop`.`mobile_number` LIKE '%$searchValue%' OR
        `shop`.`contact_person` LIKE '%$searchValue%' OR
        `shop`.`license_number` LIKE '%$searchValue%'
        ) ";
    }
    ## Total number of records without filtering
    $stmt=$retailer->retailerDetailCountCheck();
    $totalRecordsRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalRecords = (int)$totalRecordsRow['total_count'];
    ## filet query values
    $retailer->searchQuery    = $searchQuery;
    $retailer->rowStart       = $rowStart;
    $retailer->rowperpage     = $rowperpage;
    switch ($columnName1) {
        case "retail_code":
            $columnName = "`shop`.`retail_code`";
        break;
        case "retailer_name":
            $columnName = "`shop`.`name`";
        break;
        case "shop_type":
            $columnName = "`shop__type`.`name`";
        break;
        case "mobile_number":
            $columnName = "`shop`.`mobile_number`";
        break;
        case "contact_person":
            $columnName = "`shop`.`contact_person`";
        break;
        case "join_date":
            $columnName = "`shop`.`join_date`";
        break;
        case "license_number":
            $columnName = "`shop`.`license_number`";
        break;
        default:    $columnName = "`shop`.`id`";
    }
    $retailer->columnName     = $columnName;
    $retailer->columnSortOrder= $columnSortOrder;

    ## filer count check
    $stmt = $retailer->serverRetailerCheckfilter();
    $totalRecordwithFilterRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalRecordwithFilter = (int)$totalRecordwithFilterRow['total_count'];
    ## pick limit datas
    $stmt = $retailer->serverRetailerCheck();
    $data = $retailer->serverReadRetailer($stmt);
    ## Response
    $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => $totalRecordwithFilter,
        "aaData" => $data
    );
    echo json_encode($response);
}
?>
