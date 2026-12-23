<?php
## Read value

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$draw        = $_POST['draw'];
$rowStart    = $_POST['start'];
$rowperpage  = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName1 = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value'];
## oops conncetivity
$obj=new stdClass();
include_once '../config/core.php';
$inputData = getInputs();
if($_GET['v_id'] == $verification_code){
    include_once '../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    include_once '../objects/offers.php';
    $offers = new Offers($db);
    //state
    $stateId = $_GET['state_id'];
    $divisionToken = $_GET['division_token'];
    if($stateId != '0'){
        // $stateQuery = " AND `admin_offers`.`state_id` IN ('".$stateId."')";
        $stateQuery = "AND (`admin_offers`.`state_id` IN ('".$stateId."') OR '".$stateId."' IN ('', '0')) AND (`admin_offers`.`division_token` = '".$divisionToken."' OR '".$divisionToken."' IN ('', '0'))";
    }else{
        $stateQuery = " ";
    }
    ## Search 
    $searchQuery = " ";
    if($searchValue != ''){
        $searchQuery = " AND ( 
            `admin_offers`.`offer_name` LIKE '%".$searchValue."%' OR
            `products__category`.`name` LIKE '%".$searchValue."%' OR
            `admin_offers`.`offer_percentage` LIKE '%".$searchValue."%' OR
            `employees__state`.`state_name` LIKE '%".$searchValue."%' OR
            `admin_offers`.`minimum_purchase_amount` LIKE '%".$searchValue."%'
        ) ";
    }
    ## Total number of records without filtering
    $stmt=$offers->offerCountCheck();
    $totalRecords = $stmt->rowCount();
    ## filet query values
    $offers->searchQuery    = $searchQuery;
    $offers->stateQuery     =$stateQuery;
    $offers->rowStart       = $rowStart;
    $offers->rowperpage     = $rowperpage;
    switch ($columnName1) {
        case "name":
            $columnName = "`admin_offers`.`offer_name`";
        break;
        case "state_name":
            $columnName = "`admin_offers`.`state_id`";
        break;
        case "division":
            $columnName = "`products__category`.`name`";
        break;
        case "offer":
            $columnName = "`admin_offers`.`offer_percentage`";
        break;
        case "amount":
            $columnName = "`admin_offers`.`minimum_purchase_amount`";
        break;
        case "date":
            $columnName = "`admin_offers`.`created_date`";
        break;   
        default:    $columnName = "`admin_offers`.`id`";
    }
    $offers->columnName     = $columnName;
    $offers->columnSortOrder= $columnSortOrder;
    ## filer count check
    $stmt = $offers->serverOfferCheckfilter();
    $totalRecordwithFilter = $stmt->rowCount();
    ## pick limit datas
    $stmt = $offers->serverOfferCheck();
    $data = $offers->serverReadOffer($stmt);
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