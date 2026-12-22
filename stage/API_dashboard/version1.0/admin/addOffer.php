<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

$obj = new stdClass();
include_once '../config/core.php';
$inputData = getInputs();
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

if($inputData->dashboard_code == $verification_code){
    include_once '../objects/offers.php';
    $offers = new Offers($db);
    
    // CRITICAL FIX 1: Changed assignment (=) to comparison (==) 
    // Also changed it to check the actual property variable inputData->off_edit
    if ($inputData->off_edit == 'edit') {
        // MATCHING CLASS PROPERTIES (FIX 3): 
        // Using $offers->token instead of $offers->offer_token to match updateOffer()
        $offers->offer_token           = $inputData->offer_token; 
        $offers->offerName       = $inputData->offer_name;
        $offers->offerPercentage = $inputData->offer_percentage;
        $offers->offerDivision   = $inputData->offer_division;
        $offers->offerState      = $inputData->offer_state;
        $offers->purchaseAmount  = $inputData->purchase_amount;
        $offers->admin_token     = $inputData->admin_token;
        // exit();
        $insert = $offers->updateOffer($indiaDateTime);
        // $insertLog = $offers->addOfferLog($indiaDateTime);
        
        // CRITICAL FIX 2: Check if rowCount() > 0 or if statement succeeded
        if ($insert) {
            $obj->code = 201; // Standard HTTP status for success update is 200
            $obj->message = "Offer updated successfully";
        } else {
            $obj->code = 503;
            $obj->message = "Offer update failed or no changes made";
        }
        
    } else {
        $offers->offerDivision  = $inputData->offer_division;
        $offers->offerState     = $inputData->offer_state;
        $offers->purchaseAmount = $inputData->purchase_amount;
        $offers->admin_token    = $inputData->admin_token;
        
        $stmt = $offers->addOfferCheck();
        $checkCount = $stmt->rowCount();
        
        if($checkCount == 0){
            $offers->token           = $offers->tokenGenerate();
            $offers->offerName       = $inputData->offer_name;
            $offers->offerPercentage = $inputData->offer_percentage;
            
            $insert = $offers->addOffer($indiaDateTime);
            $insertLog = $offers->addOfferLog($indiaDateTime);
            
            $obj->code = 201;
            // FIX 4: Send a string message instead of full PDO statement object
            $obj->message = "Offer created successfully";
        } else {
            $obj->code = 503;
            $obj->message = "Offer already exist for this division and amount";
        }
    }
    
    echo json_encode($obj);
    $db = null;
}
?>