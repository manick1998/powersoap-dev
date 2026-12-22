<?php
class Employee{
    public $mobileNumber;
    public $employeeToken;
    public $licenseNumber;
    public $token; 
    public $name;       
    public $code; 
    public $emaiId;
    public $department;
    public $gender;
    public $joinDate;   
    public $dob;
    public $bloodGroup;
    public $address;
    public $city;
    public $street;
    public $pincode;
    public $image;
    public $proof1;
    public $proof2;
    public $proof3;
    public $proof4;
    public $proof5;
    public $area_token;
   
    public function __construct($db) {
        $this->conn = $db;
    }
    function base64_url_encode($input) {
        return strtr(base64_encode($input), '+/=', '-_,');
    }
    function employeeEmailCheck(){
        $this->emaiId = htmlspecialchars(strip_tags($this->emaiId));
        $query = "SELECT `id` FROM `employees` WHERE `email_id`=:email_id";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('email_id', $this->emaiId);
        $stmt->execute();
        return $stmt;
    }
    function employeeEmailAlreadyExist(){
        $this->emaiId = htmlspecialchars(strip_tags($this->emaiId));
        $query = "SELECT `id` FROM `employees` WHERE `email_id`=:email_id AND `token` not in (:token)";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('email_id', $this->emaiId);
        $stmt->bindParam('token', $this->token);
        $stmt->execute();
        return $stmt;
    }
    function employeeMobileNumberCheck(){
        $query = "SELECT `id` FROM `employees` WHERE `mobile_number`=:mobileNumber AND `mobile_number` != ''";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('mobileNumber', $this->mobileNumber);
        $stmt->execute();
        return $stmt;
    }

    //GST number check
    function licenseNumberCheck(){
        $query="SELECT license_number FROM employees WHERE license_number=?";
        $stmt=$this->conn->prepare($query);
        $stmt->bindParam(1, $this->licenseNumber);
        $stmt->execute();
        return $stmt;

    }

    //update GST number
    function employeeUpdateLicenseNumberCheck(){
        $query = "SELECT * FROM `employees` WHERE `license_number`=:licenseNumber AND `license_number` != '' AND `token` not in (:token)";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('licenseNumber', $this->licenseNumber);
        $stmt->bindParam('token', $this->token);
        $stmt->execute();
        return $stmt;
    }

    function employeeUpdateMobileNumberCheck(){
        $query = "SELECT * FROM `employees` WHERE `mobile_number`=:mobileNumber AND `mobile_number` != '' AND `token` not in (:token)";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('mobileNumber', $this->mobileNumber);
        $stmt->bindParam('token', $this->token);
        $stmt->execute();
        return $stmt;
    }
    function employeeDetailCheckCount(){
        $stateQuery = $this->stateQuery;
        $query = "SELECT `employees`.`id`
        FROM `employees`
        WHERE `delete_status`='1'
        AND `employees`.`deparment_token`='18028120' $stateQuery";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }
    function employeeDetailCheck(){
        $this->mobileNumber = htmlspecialchars(strip_tags($this->mobileNumber));
        $query = "SELECT `employees`.`token`,
        `employees`.`employees_code`,
        `employees`.`name`,
        `deparment`.`name` AS `deparment_name`,
        `employees`.`mobile_number`,
        `employees`.`email_id`,
        `employees`.`license_number`,
        `employees`.`join_date`,
        `employees`.`dob`
        FROM `employees`
        INNER JOIN `deparment` ON `deparment`.`token`=`employees`.`deparment_token`
        WHERE `delete_status`='1'
        AND `deparment`.`name`='Distributor'
        ORDER BY `employees`.`id` DESC";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }

      //upload pdf 
      function employeeDetailCheckPdf(){
        $stateQuery = $this->stateQuery;
        $query = "SELECT
        `employees`.`token`,
        `employees`.`employees_code`,
        `employees`.`name`,
        `employees`.`mobile_number`,
        `employees__state`.`state_name`,
        `region`.`region_name`,
        `employees`.`email_id`,
        `employees`.`join_date`
        FROM
        `employees`
        INNER JOIN `employees__state` ON `employees__state`.`state_token` = `employees`.`state_id`
        INNER JOIN `region` ON `region`.`token` = `employees`.`region_id` 
        INNER JOIN `deparment` ON `deparment`.`token`=`employees`.`deparment_token`
        WHERE `delete_status`='1'
        AND `deparment`.`name`='Distributor' $stateQuery
        ORDER BY `employees`.`id` DESC";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }


    function readEmployeeDetails($stmt) {
        $array = [];
        $employeeToken = htmlspecialchars(strip_tags($this->token));
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->employee_token = (int)$row['token'];
            $obj->employee_code  = $row['employees_code'];
            $obj->employee_name  = $row['name'];
            $obj->employee_deparment_name= $row['deparment_name'];
            $obj->employee_mobile_number = $row['mobile_number'];
            $obj->employee_license_number = $row['license_number'];
            $obj->employee_email_id  = $row['email_id'];
            $obj->employee_join_date = date("d/m/Y",strtotime($row['join_date']));
            $obj->employee_dob       = date("d/m/Y",strtotime($row['dob']));
            array_push($array, $obj);
        }
        return $array;
    }
    function serverEmployeeCheckfilter(){
        $searchQuery = $this->searchQuery;
        $stateQuery = $this->stateQuery;
        $query = "SELECT `employees`.`id`
        FROM `employees`
        INNER JOIN `employees__state` ON `employees__state`.`state_token` = `employees`.`state_id`
        INNER JOIN `region` ON `region`.`token` = `employees`.`region_id` 
        WHERE `delete_status`='1' AND `employees`.`deparment_token`='18028120' $stateQuery
        $searchQuery";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }
    function serverEmployeeCheck(){
        $rowStart    = $this->rowStart;
        $rowperpage  = $this->rowperpage;
        $searchQuery = $this->searchQuery;
        $stateQuery = $this->stateQuery;
        $columnName  = $this->columnName;
        $columnSortOrder = $this->columnSortOrder;
        $query = "SELECT
        `employees`.`token`,
        `employees`.`employees_code`,
        `employees`.`name`,
        `employees`.`mobile_number`,
        `employees__state`.`state_name`,
        `region`.`region_name`,
        `employees`.`area_token`,
        `employees`.`email_id`,
        `employees`.`join_date`,
        `employees`.`block_status`,
        `employees`.`delete_status`
        FROM
        `employees`
        INNER JOIN `employees__state` ON `employees__state`.`state_token` = `employees`.`state_id`
        INNER JOIN `region` ON `region`.`token` = `employees`.`region_id` 
        WHERE `employees`.`delete_status` = '1' AND `employees`.`deparment_token` = '18028120' $stateQuery
        $searchQuery
        ORDER BY $columnName $columnSortOrder
        LIMIT $rowStart,$rowperpage";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }
    function serverReadEmployee($stmt) {
        $data = array();
        $slno = $this->rowStart;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $slno++;
            $data[] = array(
                "slno"=>$slno,
                "employee_token"=>$row['token'],
                "employee_code"=> '<a href="javascript:void(0)" class="view_link employee_code_view" >'.$row['employees_code'].'</a>',
                "employee_name"=>$row['name'],
                "employee_mobile_number"=>$row['mobile_number'],
                "employee_email_id"=>$row['email_id'],
                "employee_join_date"=>date("m/d/Y",strtotime($row['join_date'])),
                "state_name"=>$row['state_name'],
                "region"=>$row['region_name'],
                "employee_area"=>$row['area_token'],
                "delete_status"=>$row['delete_status'],
                "block_status"=>$row['block_status'],
                "action"=> '<a><img src="assets/edit.png" class="edit_input employee_code_edit" alt=""></a>', 
                "send_password"=>'<button type="button" class="sendcrds" >Send</button>'
            );
        }
        return $data;
    }
    function employeeDetailCheckSingle(){
        $query = "SELECT `employees`.`token`,
        `employees`.`employees_code`,
        `employees`.`employee_image`,
        `employees`.`name`,
        `employees`.`gender`,
        `employees`.`region_id`,
        `employees`.`license_number`,
        `employees`.`deparment_token`,
        `deparment`.`name` AS `deparment_name`,
        `employees`.`mobile_number`,
        `employees`.`email_id`,
        `employees`.`join_date`,
        `employees`.`dob`,
        `employees`.`blood_group`,
        `employees`.`address`,
        `employees`.`area_token`,
        `employees`.`pincode`,
        `employees`.`street`,
        `employees`.`city`,
        `employees`.`address_proof`,
        `employees`.`block_status`,
        `region`.`region_name`,
        GROUP_CONCAT(`products__category`.`name`, '****') AS `division_name`,
        `employees__state`.`state_token`,
        `employees__state`.`state_name`
        FROM `employees`
        INNER JOIN `deparment` ON `deparment`.`token`=`employees`.`deparment_token`
        INNER JOIN `employees__division_mapping` ON `employees__division_mapping`.`employee_token`=`employees`.`token`
        INNER JOIN `products__category` ON `products__category`.`token`=`employees__division_mapping`.`division_token`
        INNER JOIN `region` ON `region`.`token` = `employees`.`region_id`
        LEFT JOIN `employees__state` ON `employees__state`.`state_token` = `employees`.`state_id`
        WHERE `employees`.`delete_status`='1' AND `employees__division_mapping`.`delete_status`='1'
        AND `employees`.`token`=?";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->employeeToken);
        $stmt->execute();
        return $stmt;
    }
    function readEmployeeDetailsSingle($stmt) {
        $indiaDate = $this->indiaDate;
        $array = [];
        $employeeToken = htmlspecialchars(strip_tags($this->token));
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->employee_token  = (int)$row['token'];
            $obj->block_status    = (int)$row['block_status'];
            $obj->employee_code   = $row['employees_code'];
            $obj->profile_image   = $row['employee_image'];
            $obj->employee_name   = $row['name'];
            $obj->employee_address= $row['address'];
            $obj->employee_area= $row['area_token'];
            $obj->employee_pincode= $row['pincode'];
            $obj->employee_street = $row['street'];
            $obj->employee_city   = $row['city'];
            $obj->employee_gender= ucwords(strtolower($row['gender']));
            $obj->employee_gender_val    = strtolower($row['gender']);
            $obj->region_id    = $row['region_id'];
            $obj->state_token    = $row['state_token'];
            $obj->state_name    = $row['state_name'];
            $obj->employee_deparment_name= $row['deparment_name'];
            $obj->employee_mobile_number = $row['mobile_number'];
            $obj->employee_email_id      = $row['email_id'];
            //$obj->employee_join_date     = date("d/m/Y",strtotime($row['join_date']));
            $obj->employee_join_date     = date("m/d/Y",strtotime($row['join_date']));
            $obj->employee_dob           = date("m/d/Y",strtotime($row['dob']));
            //$obj->employee_dob           = date("d/m/Y",strtotime($row['dob']));
            $dateOfBirth = $row['dob'];
            $diff = date_diff(date_create($dateOfBirth), date_create($indiaDate));
            $obj->employee_age            = $diff->format('%y')." age";
            $obj->employee_blood_group    = $row['blood_group'];
            $obj->employee_address_proof  = $row['address_proof'];
            $obj->employee_license_number = $row['license_number'];
            $obj->employee_deparment_token= $row['deparment_token'];
            $obj->employee_region_name = $row['region_name'];
            $obj->employee_address_full      = $row['address'].", ".$row['city']." - ".$row['pincode'];
            $array_division = [];
            $division_string  = rtrim($row["division_name"],'****');
            $array_division = explode("****,",$division_string);
            $obj->division_name = $array_division;
            
            $array_attachment = [];
            $query1 = "SELECT `id`,
            `attachment_url` 
            FROM `employees__attachments`
            WHERE `employee_token`=?";
            $stmt1  = $this->conn->prepare( $query1 );
            $stmt1->bindParam(1, $row['token']);
            $stmt1->execute();
            while ($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) {
                $obj1 = new stdClass;
                $obj1->attachment_id = $row1['id'];
                $obj1->attachment    = $row1['attachment_url'];
                array_push($array_attachment, $obj1);
            }
            
            $array_division = [];
            $query2 = "SELECT `id`,
            `division_token`
            FROM `employees__division_mapping`
            WHERE `employee_token`=?
            AND delete_status='1'";
            $stmt2  = $this->conn->prepare( $query2 );
            $stmt2->bindParam(1, $row['token']);
            $stmt2->execute();
            while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                array_push($array_division, $row2['division_token']);
            }
            $obj->employee_attachment= $array_attachment;
            $obj->employee_division  = $array_division;
            array_push($array, $obj);
        }
        return $array;
    }
    function addEmployee($indiaDateTime){
        $this->name = htmlspecialchars(strip_tags($this->name));
        $query = "INSERT INTO `employees` 
        SET `token`=:token,
        `name`=:name,
        `date_time`='$indiaDateTime',
        `employees_code`=:code,
        `email_id`=:email,
        `password`=:password,
        `deparment_token`=:department,
        `admin_distributor_token`='',
        `region_id`=:employee_region,
        `gender`='',
        `mobile_number`=:mobile,
        `join_date`=:joindate,
        `dob`='',
        `blood_group`='',
        `address`=:address,
        `street`='',
        `area_token`=:area,
        `city`=:city,
        `pincode`=:pincode,
        `address_proof`=:addressproof,
        `state_id`=:employee_state,
        `delete_status`='1',
        `employee_image`=:image,
        `license_number`=:license_number";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('token', $this->token);
        $stmt->bindParam('name', $this->name);
        $stmt->bindParam('code', $this->code);
        $stmt->bindParam('email', $this->emaiId);
        $stmt->bindParam('password', $this->password);
        $stmt->bindParam('department', $this->department);
        $stmt->bindParam('employee_region', $this->employee_region);
        $stmt->bindParam('mobile', $this->mobileNumber);
        $stmt->bindParam('joindate', $this->joinDate);
        $stmt->bindParam('address', $this->address);
        $stmt->bindParam('area', $this->area);
        $stmt->bindParam('city', $this->city);
        $stmt->bindParam('pincode', $this->pincode);
        $stmt->bindParam('addressproof', $this->proof1);
        $stmt->bindParam('employee_state', $this->employee_state);
        $stmt->bindParam('image', $this->image);
        $stmt->bindParam('license_number', $this->licenseNumber);
        $stmt->execute();
        return $stmt;
    }
  //area insert
    function area_insert($indiaDateTime){
        $query="INSERT INTO `area`  SET `state_token`=:employee_state,`region_token`=:employee_region,`area_token`=:area_token,`area_name`=:area,`datetime`='$indiaDateTime'";
        $stmt=$this->conn->prepare($query);
        $stmt->bindParam('employee_state', $this->employee_state);
        $stmt->bindParam('employee_region', $this->employee_region);
        $stmt->bindParam('area_token', $this->area_token);
        $stmt->bindParam('area', $this->area);
        $stmt->execute();
        return true;
}

    function updateEmployee($indiaDateTime){
        $this->name = htmlspecialchars(strip_tags($this->name));
        $query = "UPDATE `employees` 
        SET `name`=:name,
        `email_id`=:email,
        `deparment_token`=:department,
        `region_id`=:employee_region,
        `gender`='',
        `mobile_number`=:mobile,
        `join_date`=:joindate,
        `dob`='',
        `blood_group`='',
        `address`=:address,
        `area_token`=:area,
        `street`=:street,
        `city`=:city,
        `pincode`=:pincode,
        `address_proof`=:addressproof,
        `state_id`=:employee_state,
        `employee_image`=:image,
        `license_number`=:license_number
        WHERE `token`=:token";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('token', $this->token);
        $stmt->bindParam('name', $this->name);
        $stmt->bindParam('email', $this->emaiId);
        $stmt->bindParam('department', $this->department);
        $stmt->bindParam('employee_region', $this->employee_region);
        $stmt->bindParam('mobile', $this->mobileNumber);
        $stmt->bindParam('joindate', $this->joinDate);
        $stmt->bindParam('address', $this->address);
        $stmt->bindParam('area', $this->area);
        $stmt->bindParam('street', $this->street);
        $stmt->bindParam('city', $this->city);
        $stmt->bindParam('pincode', $this->pincode);
        $stmt->bindParam('addressproof', $this->proof1);
        $stmt->bindParam('image', $this->image);
        $stmt->bindParam('license_number', $this->licenseNumber);
        $stmt->bindParam('employee_state', $this->employee_state);
        $stmt->execute();
        return $stmt;
    }
    function insertDistributorPassword(){
        $query = "UPDATE `employees` 
        SET `password`=:password
        WHERE `token`=:token 
        AND `email_id`=:email";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('token', $this->token);
        $stmt->bindParam('email', $this->email);
        $stmt->bindParam('password', $this->password);
        $stmt->execute();
        return $stmt;
    }
    function deleteAllDivision(){
        $query = "UPDATE `employees__division_mapping` 
        SET `delete_status`='2'
        WHERE `employee_token`=:employee_token";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('employee_token', $this->token);
        $stmt->execute();
    }
    function divisionInsert($divisionToken,$indiaDateTime){
        $query = "INSERT INTO `employees__division_mapping` 
        SET `employee_token`=:employee_token,
        `division_token`=:division_token,
        `delete_status`=1,
        `datetime`='$indiaDateTime'";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('employee_token', $this->token);
        $stmt->bindParam('division_token', $divisionToken);
        $stmt->execute();
        return true;
    }
    function insertDistributorStock($divisionToken){
       $distributor_token = $this->token;
       $prodQuery = "SELECT `category_token`, `token` AS `product_token` FROM `products` WHERE `category_token`='$divisionToken'";
       $prodStmt = $this->conn->prepare( $prodQuery );
       $prodStmt->execute();
       $distributor_stock = [];
            while($distrow = $prodStmt->fetch(PDO::FETCH_ASSOC)){
                $distributor_stock[] = "(".$distrow["product_token"].",".$distrow["category_token"].",'$distributor_token','0','0','0','0','Added','0')";
            }
            $stockInsert = "INSERT INTO `stock__distributor`(`product_token`, `pro_cat_token`, `employee_token`, `stock_in_hand`, `monthly_avg`, `mfs`, `aog`, `status`,`is_active`) VALUES ".implode(", ", $distributor_stock);
            $intStmt = $this->conn->prepare( $stockInsert );
            if($intStmt->execute()){
                return true;
            }else{
                return false;
            }  
    }
    function divisionUpdate($divisionToken){
        $query = "UPDATE `employees__division_mapping` 
        SET `delete_status`='1'
        WHERE `employee_token`=:employee_token
        AND `division_token`=:division_token";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('employee_token', $this->token);
        $stmt->bindParam('division_token', $divisionToken);
        $stmt->execute();
    }
    function employeeDivisionCheck($division){
        $query = "SELECT `id` 
        FROM `employees__division_mapping` 
        WHERE `employee_token`=:employee_token 
        AND `division_token`=:division_token";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam('employee_token', $this->token);
        $stmt->bindParam('division_token', $division);
        $stmt->execute();
        return $stmt;
    }
    function proofInsert($token,$proof){
        $query = "INSERT INTO `employees__attachments` SET `employee_token`=?,
        `attachment_url`=?,
        `attachment_type`='ADDRESS'";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $token);
        $stmt->bindParam(2, $proof);
        $stmt->execute();
        return true;
    }
    function proofUpdate($proof,$id){
        $query = "UPDATE `employees__attachments` SET 
        `attachment_url`=?,
        `attachment_type`='ADDRESS'
        WHERE id=?";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $proof);
        $stmt->bindParam(2, $id);
        $stmt->execute();
        return true;
    }
    function tokenGenerate(){
        $random = rand(10000000,99999999);
        $val=true;
        do{
            $query = "SELECT `id` FROM `employees` WHERE `token`=?";
            $stmt = $this->conn->prepare( $query );
            $stmt->bindParam(1, $random);
            $stmt->execute();
            if($stmt->rowCount()==0){
                $val = false;
            }else{
                $random = rand(10000000,99999999);
            }
        }while($val);
        return $random;
    }
    function employeeCheckToken(){
        $query = "SELECT `id` FROM `employees` WHERE `mobile_number`=?";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->employeeToken);
        $stmt->execute();
        return $stmt;
    }
    function employeeStatusUpdate(){
        $query = "UPDATE `employees` SET `block_status`=? WHERE `token`=?";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->statusValue);
        $stmt->bindParam(2, $this->employeeToken);
        $stmt->execute();
        return true;
    }
    
      function employeeDailyCount(){
        $stateQuery = $this->stateQuery;
        $query = "SELECT 
        `orders`.`date_time`
        FROM `orders` 
        INNER JOIN `employees` AS `sales_man` ON `sales_man`.`token`=`orders`.`employee_token`
        INNER JOIN `employees` AS `distributor` ON `distributor`.`token`=`orders`.`distributor_token` $stateQuery
        INNER JOIN `deparment` ON `sales_man`.`deparment_token` = `deparment`.`token`
        INNER JOIN `shop` ON `orders`.`shop_token` = `shop`.`token`
        INNER JOIN `units` ON `shop`.`unit_token` = `units`.`token`
        WHERE `orders`.`delivery` != 'Cancelled'
        GROUP BY `orders`.`employee_token`,CAST(`orders`.`date_time` AS DATE)";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt; 
    }
    
    function employeeDaliyCheckFilter(){
       $dateQuery   = $this->dateQuery;
       $stateQuery = $this->stateQuery;
         $query = "SELECT 
        `orders`.`date_time`
        FROM `orders` 
        INNER JOIN `employees` AS `sales_man` ON `sales_man`.`token`=`orders`.`employee_token`
        INNER JOIN `employees` AS `distributor` ON `distributor`.`token`=`orders`.`distributor_token` $stateQuery
        INNER JOIN `deparment` ON `sales_man`.`deparment_token` = `deparment`.`token`
        INNER JOIN `shop` ON `orders`.`shop_token` = `shop`.`token`
        INNER JOIN `units` ON `shop`.`unit_token` = `units`.`token`
        WHERE 1
        $dateQuery AND `orders`.`delivery` != 'Cancelled'
        GROUP BY `orders`.`employee_token`,CAST(`orders`.`date_time` AS DATE)";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt; 
    }
    
    function employeeDaliyCheckSearch(){
        $searchQuery   = $this->searchQuery;
        $stateQuery = $this->stateQuery;
         $query = "SELECT 
        `orders`.`date_time`
        FROM `orders` 
        INNER JOIN `employees` AS `sales_man` ON `sales_man`.`token`=`orders`.`employee_token`
        INNER JOIN `employees` AS `distributor` ON `distributor`.`token`=`orders`.`distributor_token` $stateQuery
        INNER JOIN `deparment` ON `sales_man`.`deparment_token` = `deparment`.`token`
        INNER JOIN `shop` ON `orders`.`shop_token` = `shop`.`token`
        INNER JOIN `units` ON `shop`.`unit_token` = `units`.`token`
        WHERE 1 
        $searchQuery AND `orders`.`delivery` != 'Cancelled'
        GROUP BY `orders`.`employee_token`,CAST(`orders`.`date_time` AS DATE)";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt; 
    }
    
    function serverEmployeeDailySummaryCheck(){
        $rowStart    = $this->rowStart;
        $rowperpage  = $this->rowperpage;
        $stateQuery = $this->stateQuery;
        $searchQuery = $this->searchQuery;
        $dateQuery   = $this->dateQuery;
        $columnName  = $this->columnName;
        $columnSortOrder = $this->columnSortOrder;
        $query = "SELECT 
        `orders`.`date_time`, 
        `sales_man`.`name` AS `employee_name`, 
        `sales_man`.`token` AS `employee_token`, 
        `deparment`.`name` AS `department_name`,
        `distributor`.`name` AS `distributor_name`,
        COUNT(DISTINCT `orders`.`shop_token`) AS `outlet_covered`,
        `orders`.`unit_shop_count` AS `outletList`,
        `units`.`name` AS `location_name`,
        `units`.`token` AS `unit_token`
       	FROM `orders` 
        INNER JOIN `employees` AS `sales_man` ON `sales_man`.`token`=`orders`.`employee_token`
        INNER JOIN `employees` AS `distributor` ON `distributor`.`token`=`orders`.`distributor_token` $stateQuery
        INNER JOIN `deparment` ON `sales_man`.`deparment_token` = `deparment`.`token`
        INNER JOIN `shop` ON `orders`.`shop_token` = `shop`.`token`
        INNER JOIN `units` ON `shop`.`unit_token` = `units`.`token`
        WHERE 1
        $searchQuery
        $dateQuery AND `orders`.`delivery` != 'Cancelled'
        GROUP BY `orders`.`employee_token`, CAST(`orders`.`date_time` AS DATE)
        ORDER BY $columnName $columnSortOrder
        LIMIT $rowStart,$rowperpage";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt; 
    }
    function readEmployeeDailySummary($stmt) {
        $data = array();
        $slno = $this->rowStart;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $slno++;
            $productivity = $row['outlet_covered']/$row['outletList'];
            $data[] = array(
                "slno"=>$slno,
                "date_value"=>date("Y-m-d",strtotime($row['date_time'])),
                "employee_token"=>$row['employee_token'],
                "date_time"=>'<a class="view_link" >'.date("d/m/Y",strtotime($row['date_time'])).'</a>',
                "distributor_name"=>$row['distributor_name'],
                "employee_name"=>ucwords($row['employee_name']),
                "deparment_name"=>ucwords($row['department_name']),
                "outlet"=>$row['outlet_covered'].'/'.$row['outletList'],
                "location_name"=>ucwords($row['location_name']),
                "productivity"=>round((float)$productivity*5,2).'/5'
            );
        }
        return $data;
    }
    
    function employeeDateDetail(){
        $selectedDate = $this->selectedDate;
        $query = "SELECT 
        `orders`.`token`,
        `shop`.`token` AS `shop_token`,
        `shop`.`name` AS `shop_name`,
        `shop__type`.`name` AS `shop_type`,
        `employees`.`name` AS `employee_name`,
        `orders`.`items`,
        `orders`.`billing_amount`
        FROM `orders`
        INNER JOIN `shop` ON `shop`.`token`=`orders`.`shop_token`
        INNER JOIN `shop__type` ON `shop__type`.`token`=`shop`.`shop_type_code`
        INNER JOIN `employees` ON `employees`.`token`=`orders`.`employee_token`
        WHERE `orders`.`date_time` LIKE '$selectedDate%' AND `orders`.`delivery` != 'Cancelled' AND `orders`.`employee_token`=? ORDER BY `orders`.`date_time` desc";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->employeeToken);
        $stmt->execute();
        return $stmt;
    }
    function readEmployeeDateDetail($stmt) {
        $array = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->order_token   = $row['token'];
            $obj->shop_token    = $row['shop_token'];
            $obj->shop_name     = $row['shop_name'];
            $obj->shop_type     = $row['shop_type'];
            $obj->employee_name = $row['employee_name'];
            $obj->items         = $row['items'];
            $obj->billing_amount= $row['billing_amount'];
            array_push($array, $obj);
        }
        return $array;
    }

    function employeeDateItemDetail(){
        $selectedDate = $this->selectedDate;
        $query = "SELECT 
        `products`.`name` AS `item_name`,
         SUM(CASE
        	WHEN `orders__items`.`units` = 'Box' THEN `orders__items`.`quantity` * `products`.`piece_count`
        	WHEN `orders__items`.`units` = 'Nos' THEN `orders__items`.`quantity`
        	Else 0
        	END) AS `quantity`,
        `orders__items`.`price_per_unit`,
        `orders__items`.`misc_price`,
        `orders__items`.`units`
        FROM `orders`
        INNER JOIN `orders__items` ON `orders__items`.`order_token`=`orders`.`token`
        INNER JOIN `products` ON `products`.`token`=`orders__items`.`product_token`
        WHERE `orders`.`date_time` LIKE '$selectedDate%' AND `orders`.`delivery` != 'Cancelled' AND `orders`.`employee_token`=? GROUP BY `orders__items`.`product_token`";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->employeeToken);
        $stmt->execute();
        return $stmt;
    }
    function readEmployeeDateItemDetail($stmt) {
        $array = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->item_name     = $row['item_name'];
            $obj->quantity      = $row['quantity'];
            $obj->price_per_unit= $row['price_per_unit'];
            $obj->misc_price    = $row['misc_price'];
            $obj->units         = 'Nos';
            array_push($array, $obj);
        }
        return $array;
    }
    function employeeDateItemDetailShop(){
        $selectedDate = $this->selectedDate;
        $query = "SELECT 
        `products`.`name` AS `item_name`,
        `products`.`item_code` AS `item_code`,
        `orders__items`.`quantity`,
        `orders__items`.`price_per_unit`,
        `orders__items`.`misc_price`,
        `orders__items`.`units`
        FROM `orders`
        INNER JOIN `orders__items` ON `orders__items`.`order_token`=`orders`.`token`
        INNER JOIN `products` ON `products`.`token`=`orders__items`.`product_token`
        WHERE `orders`.`date_time` LIKE '$selectedDate%'
        AND `orders`.`employee_token`=?
        AND `orders`.`shop_token`=?
        AND `orders`.`token`=?
        AND `orders__items`.`delete_status`=1";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->employeeToken);
        $stmt->bindParam(2, $this->shopToken);
        $stmt->bindParam(3, $this->orderToken);
        $stmt->execute();
        return $stmt;
    }
    function readEmployeeDateItemDetailShop($stmt) {
        $array = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->item_name     = $row['item_name'];
            $obj->item_code     = $row['item_code'];
            $obj->quantity      = $row['quantity'];
            $obj->price_per_unit= $row['price_per_unit'];
            $obj->misc_price    = $row['misc_price'];
            $obj->units         = $row['units'];
            array_push($array, $obj);
        }
        return $array;
    }
   function getAllRegion(){
        $stateQuery = $this->stateQuery;
        $queryregion = "SELECT `region`.`token`, `region`.`region_name`, `employees__state`.`state_name`, `employees__state`.`state_token`  FROM `region`
        INNER JOIN `employees__state` ON `region`.`state_id` = `employees__state`.`state_token` WHERE 1 $stateQuery";
        $stmtregion = $this->conn->prepare( $queryregion );
        $stmtregion->execute();
        $array_region = [];
        while ($row1 = $stmtregion->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->region_token = $row1['token'];
            $obj->region_name = $row1['region_name'];
            $obj->state_name = $row1['state_name'];
            $obj->state_token = $row1['state_token'];
            array_push($array_region, $obj);
        }
        return $array_region;
   }
   function getAllStates(){
        $state_token = $this->state_token; 
        $querystate = "SELECT `state_token`, `state_name` FROM `employees__state` WHERE 1 $state_token";
        $stmtstate = $this->conn->prepare( $querystate );
        $stmtstate->execute();
        $array_state = [];
        while ($row1 = $stmtstate->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->state_token = $row1['state_token'];
            $obj->state_name = $row1['state_name'];
            array_push($array_state, $obj);
        }
        return $array_state;
   }
   function addRegion($indiaDateTime){
       $query1 = "INSERT INTO `region` SET
       `date_time`='$indiaDateTime',
       `token`=:token,
       `region_name`=:region_name,
       `state_id`=:state_token";
       $stmt1 = $this->conn->prepare( $query1 );
       $stmt1->bindParam('token', $this->token);
       $stmt1->bindParam('region_name', $this->region_name);
       $stmt1->bindParam('state_token', $this->state_token);
       if($stmt1->execute()){
           return true;
       }else{
           return false;
       }
   }
   function updateRegionName($indiaDateTime){
       $query2 = "UPDATE `region` SET `date_time`='$indiaDateTime', `region_name`=?, `state_id`=? WHERE `token`=?";
       $stmt2 = $this->conn->prepare( $query2 );
       $stmt2->bindParam(1, $this->region_name);
       $stmt2->bindParam(2, $this->state_token);
       $stmt2->bindParam(3, $this->region_token);
       if($stmt2->execute()){
           return true;
       }else{
           return false;
       }
   }    
   function salesRepCount(){
      $salesRepquery = "SELECT `id` FROM `employees` WHERE `deparment_token`=72602780";
      $stmtrep = $this->conn->prepare( $salesRepquery );
      $stmtrep->execute();
      return $stmtrep; 
   }
    function serverSalesRepCheck(){  
        $stateQuery = $this->stateQuery; 
        $query = "SELECT
        `employees`.`token`,
        `employees`.`name`,
        `region`.`region_name`,
        `employees`.`email_id`,
        `employees`.`mobile_number`,
        `employees`.`date_time`
        FROM
        `employees`
        INNER JOIN `region` ON `employees`.`region_id`=`region`.`token` WHERE `deparment_token`=72602780 $stateQuery";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }
    function readSalesRepCheck($stmt){
        $array_salesrep = [];
        while ($row1 = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->employee_token = $row1['token'];
            $obj->employee_name = $row1['name'];
            $obj->region_name = $row1['region_name'];
            $obj->email_id = $row1['email_id'];
            $obj->mobile_number = $row1['mobile_number'];
            $obj->date_time = nl2br(date("d/m/Y \n h:i A",strtotime($row1['date_time'])));
            array_push($array_salesrep, $obj);
        }
        return $array_salesrep;
    }
    function insertNewSalesRep($indiaDateTime){
        $insertSales = "INSERT INTO `employees` SET
        `token`=:token,
        `name`=:sales_rep_name,
        `date_time`='$indiaDateTime',
        `employees_code`=:employee_code,
        `email_id`=:sales_rep_mailid,
        `password`='',
        `deparment_token`='72602780',
        `admin_distributor_token`='',
        `region_id`=:region_token,
        `gender`='',
        `mobile_number`=:mobileNumber,
        `join_date`='',
        `dob`='',
        `blood_group`='',
        `address`='',
        `pincode`='',
        `street`='',
        `city`='',
        `address_proof`='',
        `license_number`='',
        `state_id`=:state_token,
        `delete_status`='1',
        `block_status`='1',
        `employee_image`='',
        `otp`=''";
        $stmtSales = $this->conn->prepare( $insertSales );
        $stmtSales->bindParam('token', $this->token);
        $stmtSales->bindParam('sales_rep_name', $this->sales_rep_name);
        $stmtSales->bindParam('mobileNumber', $this->mobileNumber);
        $stmtSales->bindParam('employee_code', $this->employee_code);
        $stmtSales->bindParam('sales_rep_mailid', $this->sales_rep_mailid);
        $stmtSales->bindParam('region_token', $this->region_token);
        $stmtSales->bindParam('state_token', $this->state_token);
        if($stmtSales->execute()){
           return true;
        }else{
           return false;
        } 
    }
    function insertRegionWiseDistributor($indiaDateTime){
        $regionquery = "INSERT INTO `region__sales_rep` SET
        `date_time`='$indiaDateTime',
        `region_token`=:employee_region,
        `distributor_token`=:token";
        $stmtregion = $this->conn->prepare( $regionquery );
        $stmtregion->bindParam('employee_region', $this->employee_region);
        $stmtregion->bindParam('token', $this->token);
        if($stmtregion->execute()){
           return true;
        }else{
           return false;
        } 
    }
    function isDistributorExistInRegion(){
        $queryreg = "SELECT `region_token`, `distributor_token`, `is_active`
        FROM `region__sales_rep`
        WHERE `distributor_token`=? AND `region_token`!=? AND `is_active`='1'";
        $stmtreg = $this->conn->prepare( $queryreg );
        $stmtreg->bindParam(1, $this->token);
        $stmtreg->bindParam(2, $this->employee_region);
        $stmtreg->execute(); 
        return $stmtreg;
    }
    function updateRegionWiseDistributor($indiaDateTime){
        $regionquery1 = "UPDATE `region__sales_rep` SET
        `is_active`='0',
        `last_modified`='$indiaDateTime'
        WHERE `distributor_token`=:token";
        $stmtregion1 = $this->conn->prepare( $regionquery1 );
        $stmtregion1->bindParam('token', $this->token);
        if($stmtregion1->execute()){
           return true;
        }else{
           return false;
        } 
    }
    function selectSingleSalesRep(){
        $queryselect = "SELECT `token`, `name`, `email_id`, `region_id`, `mobile_number`, `state_id` FROM `employees` WHERE `token`=?";
        $stmtselect = $this->conn->prepare( $queryselect );
        $stmtselect->bindParam(1, $this->employee_token);
        $stmtselect->execute();
        return $stmtselect;
    }
    function readSingleSalesRep($stmt){
       $array_salesrep1 = [];
        while ($row1 = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->employee_token = $row1['token'];
            $obj->employee_name = $row1['name'];
            $obj->region_token = $row1['region_id'];
            $obj->email_id = $row1['email_id'];
            $obj->mobile_number = $row1['mobile_number'];
            $obj->state_token = $row1['state_id'];
            array_push($array_salesrep1, $obj);
        }
        return $array_salesrep1; 
    }
    function updateSalesRep(){
        $updateSales = "UPDATE `employees` SET 
        `name`=:sales_rep_name, 
        `email_id`=:sales_rep_mailid, 
        `region_id`=:region_token, 
        `mobile_number`=:mobileNumber,
        `state_id`=:state_token
        WHERE `token`=:token";
        $stmtupt = $this->conn->prepare( $updateSales );
        $stmtupt->bindParam('token', $this->token);
        $stmtupt->bindParam('sales_rep_name', $this->sales_rep_name);
        $stmtupt->bindParam('region_token', $this->region_token);
        $stmtupt->bindParam('sales_rep_mailid', $this->sales_rep_mailid);
        $stmtupt->bindParam('mobileNumber', $this->mobileNumber);
        $stmtupt->bindParam('state_token', $this->state_token);
        if($stmtupt->execute()){
           return true;
        }else{
           return false;
        }
    }
    function getSalesRepVisitedLocation(){
        $shopQuery = "SELECT 
        `shop`.`name` AS `shop_name`, 
        `employee__map_log`.`latitude`,
        `employee__map_log`.`longitude`,
        `employee__map_log`.`date_time`
        from `employee__map_log` 
        INNER JOIN `shop` ON `employee__map_log`.`shop_token`=`shop`.`token`
        WHERE `employee__map_log`.`employee_token`=? AND DATE(`employee__map_log`.`date_time`) = DATE(CURDATE()) ORDER BY `employee__map_log`.`date_time` ASC";
        $stmtpos = $this->conn->prepare( $shopQuery );
        $stmtpos->bindParam(1, $this->employee_token);
        $stmtpos->execute();
        return $stmtpos;
    }
    function viewSalesRepVisitedLocation($stmtloc){
        $location_log = [];
        while($rowlog = $stmtloc->fetch(PDO::FETCH_ASSOC)){
            $obj = new stdClass;
            $obj->shop_name = $rowlog["shop_name"];
            $obj->employee_lat = $rowlog["latitude"];
            $obj->employee_lon = $rowlog["longitude"];
            $obj->employee_date_time = date("h:i A",strtotime($rowlog['date_time']));
            array_push($location_log, $obj);
        }
        return $location_log;
    }
    
     function getVisitedShopLog(){
        $shopQuery = "SELECT 
        `shop`.`name` AS `shop_name`, 
        concat(`employee__map_log`.`latitude`,' , ',`employee__map_log`.`longitude`) AS `position`, 
        `employee__map_log`.`date_time` 
        from `employee__map_log` 
        INNER JOIN `shop` ON `employee__map_log`.`shop_token`=`shop`.`token`
        WHERE `employee__map_log`.`employee_token`=? AND DATE(`employee__map_log`.`date_time`) = DATE(CURDATE()) ORDER BY `employee__map_log`.`date_time` ASC";
        $stmtpos = $this->conn->prepare( $shopQuery );
        $stmtpos->bindParam(1, $this->employee_token);
        $stmtpos->execute();
        return $stmtpos;
    }
    function viewVisitedShopLog($stmtloc){
        $log = [];
        while($rowlog = $stmtloc->fetch(PDO::FETCH_ASSOC)){
            $obj = new stdClass;
            $obj->shop_name = $rowlog["shop_name"];
            $obj->position = $rowlog["position"];
            $obj->date_time = nl2br(date("d/m/Y \n h:i A",strtotime($rowlog['date_time'])));
            array_push($log, $obj);
        }
        return $log;
    }

    //select state
    function selectState(){
        $query = "SELECT
        *
    FROM
        `employees__state`
    WHERE
        state_name = ?";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $this->state_name);
        $stmt->execute();
        return $stmt;
    }
    function insertState($indiaDateTime){
        $query = "INSERT INTO `employees__state` SET
        `date_time`='$indiaDateTime',
        `state_token`=:state_token,
        `state_name`=:state_name";
        $stmt1 = $this->conn->prepare( $query );
        $stmt1->bindParam('state_token', $this->state_token);
        $stmt1->bindParam('state_name', $this->state_name);
        $stmt1->execute();
        return $stmt1;
    }
    //region validation 
    function regionExists(){
        $regSql = "SELECT `region_name` FROM `region` WHERE `region_name`=? AND `state_id`=? AND `status`='1'";
        if (isset($this->region_token) && !empty($this->region_token)) {
            $regSql .= " AND `token`!=?";
        }
        $regstmt = $this->conn->prepare($regSql);
        $regstmt->bindParam(1, $this->region_name);
        $regstmt->bindParam(2, $this->state_token);
        if (isset($this->region_token) && !empty($this->region_token)) {
            $regstmt->bindParam(3, $this->region_token);
        }
        $regstmt->execute();
        return $regstmt;
    }
    //leave_management
    function leaveManagement(){
        $rowStart    = $this->rowStart;
        $rowperpage  = $this->rowperpage;
        $searchQuery = $this->searchQuery;
        $stateQuery = $this->stateQuery;
        $columnName  = $this->columnName;
        $columnSortOrder = $this->columnSortOrder;
        $query="SELECT
        employees.name,
        sales_rep__leave.sales_rep_token,
        sales_rep__leave.date_time,
        sales_rep__leave.reason
    FROM
        employees
    JOIN sales_rep__leave ON employees.token = sales_rep__leave.sales_rep_token  WHERE `employees`.`delete_status` = '1' AND `employees`.`deparment_token` = '72602780' 
    $stateQuery $searchQuery
    ORDER BY $columnName $columnSortOrder
    LIMIT $rowStart,$rowperpage";
    $stmt=$this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
    }
    function readLeaveMangement($stmt){
        $data = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
         $data[]=array(
            "token"=>$row["sales_rep_token"],
            "salesname" => $row["name"],
            "date_time" =>nl2br(date("d/m/Y \n h:i A",strtotime($row['date_time']))),
            "reason" => $row["reason"]
         );
        }
        return $data;
    }
    //count leave
    function countLeave(){
        $query="SELECT sales_rep_token FROM `sales_rep__leave`";
        $stmt=$this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
        //leaveapply
        function insertLeave($indiaDateTime){
            $query = "INSERT INTO `sales_rep__leave` SET
            `sales_rep_token`=:sales_rep_token,
            `admin_token`=:admin_token,
            `date_time`='$indiaDateTime',
            `apply_date`=:apply_date,
            `reason`=:reason";
            $stmt1 = $this->conn->prepare( $query );
            $stmt1->bindParam('sales_rep_token', $this->sales_rep_token);
            $stmt1->bindParam('admin_token', $this->admin_token);
            $stmt1->bindParam('apply_date', $this->apply_date);
            $stmt1->bindParam('reason', $this->reason);
            if($stmt1->execute()){
                return true;
             }else{
                return false;
             }
        }
        //checkleave
        function checkleave(){
            $query = "SELECT `id` FROM `sales_rep__leave` WHERE `apply_date` = ? AND `sales_rep_token` = ?";
            $stmt1 = $this->conn->prepare( $query );
            $stmt1->bindParam(1, $this->apply_date);
            $stmt1->bindParam(2, $this->sales_rep_token);
            $stmt1->execute();
            return $stmt1;
        }
        //selecte all states
        function selectAllState(){
            $query = "SELECT `state_token`,`state_name` FROM `employees__state`";
            $stmt1 = $this->conn->prepare( $query );
            $stmt1->execute();
            return $stmt1;
        }
        function fetchState($stmt1){
            $state = [];
            while($row= $stmt1->fetch(PDO::FETCH_ASSOC)){
                $obj = new stdClass;
                $obj->state_token = $row["state_token"];
                $obj->state_name = $row["state_name"];
                array_push($state, $obj);
            }
        return $state;
        }
        //select all region
        function selectAllRegion(){
            $query = "SELECT `token` AS `region_token`,`region_name` FROM `region`";
            $stmt1 = $this->conn->prepare( $query );
            $stmt1->execute();
            return $stmt1;
        }
        function fetchAllRegion($stmt1){
            $region = [];
            while($row= $stmt1->fetch(PDO::FETCH_ASSOC)){
                $obj = new stdClass;
                $obj->region_token = $row["region_token"];
                $obj->region_name = $row["region_name"];
                array_push($region, $obj);
            }
        return $region;
        }

        //select all areas
        function selectAllAreas(){
            $query = "SELECT `area_token`,`area_name` FROM `area`";
            $stmt1 = $this->conn->prepare( $query );
            $stmt1->execute();
            return $stmt1;
        }
        function fetchAllAreas($stmt1){
            $area = [];
            while($row= $stmt1->fetch(PDO::FETCH_ASSOC)){
                $obj = new stdClass;
                $obj->area_token = $row["area_token"];
                $obj->area_name = $row["area_name"];
                array_push($area, $obj);
            }
        return $area;
        }

        //select region
        function selectRegion(){
            $query = "SELECT `token`,`region_name` FROM `region` WHERE `state_id` = ?";
            $stmt = $this->conn->prepare( $query );
            $stmt->bindParam(1, $this->stateToken);
            $stmt->execute();
            return $stmt;
        }
        function fetchRegion($stmt){
            $region = [];
                while($row= $stmt->fetch(PDO::FETCH_ASSOC)){
                    $obj = new stdClass;
                    $obj->region_token = $row["token"];
                    $obj->region_name = $row["region_name"];
                    array_push($region, $obj);
                }
            return $region;
        }
        //select area 
        function selectArea(){
            $query = "SELECT `area_token`,`area_name` FROM `area` WHERE `region_token` = ?";
            $stmt = $this->conn->prepare( $query );
            $stmt->bindParam(1, $this->regionToken);
            $stmt->execute();
            return $stmt;
        }
        function fetchArea($stmt){
            $area = [];
                while($row= $stmt->fetch(PDO::FETCH_ASSOC)){
                    $obj = new stdClass;
                    $obj->area_token = $row["area_token"];
                    $obj->area_name = $row["area_name"];
                    array_push($area, $obj);
                }
            return $area;
        }

        //check schedule
        function checkSchedule(){
            $query = "SELECT * FROM `schedule_sales_rep` WHERE `sales_rep_token` = ? AND `schedule_date` = ?";
            $stmt = $this->conn->prepare( $query );
            $stmt->bindParam(1, $this->sales_rep_name);
            $stmt->bindParam(2, $this->schedule_date);
            $stmt->execute();
            return $stmt;
        }
        //salesRepschedule insert
        function salesRepschedule(){
            $sales_rep_token = $this->sales_rep_name;
            $date = $this->schedule_date;
            $areaToken = $this->areaToken;
            $stateToken = $this->stateToken;
            $regionToken = $this->regionToken;
            foreach($areaToken as $area_token){
                $inserts[] = "('$sales_rep_token','$date','$stateToken','$regionToken','$area_token')";
            }
            $query = "INSERT INTO `schedule_sales_rep`(`sales_rep_token`, `schedule_date`, `state_token`, `region_token`, `area_token`) VALUES ".implode(", ", $inserts);
            $stmt = $this->conn->prepare( $query );
            if($stmt->execute()){
                return true;
             }else{
                return false;
             }
        }
        //select scheduled sales rep
        function allScheduledSaleRep(){
            $query = "SELECT
            `employees`.`token` AS `saleRepToken`,
            `employees`.`name` AS `salesRepName`,
            `schedule_sales_rep`.`schedule_date`,
            `employees__state`.`state_name`,
            `region`.`region_name`
        FROM
            `employees`
        INNER JOIN `schedule_sales_rep` ON `employees`.`token` = `schedule_sales_rep`.`sales_rep_token`
        INNER JOIN `employees__state` ON `employees__state`.`state_token` = `schedule_sales_rep`.`state_token`
        INNER JOIN `area` ON `area`.`area_token` = `schedule_sales_rep`.`area_token`
        INNER JOIN `region` ON `region`.`token` = `schedule_sales_rep`.`region_token`
        WHERE
            `schedule_sales_rep`.`status` = 1
        GROUP BY
            `schedule_sales_rep`.`sales_rep_token`,
            `schedule_sales_rep`.`schedule_date`";
            $stmt = $this->conn->prepare( $query );
            $stmt->execute();
            return $stmt;
        }
        function fetchAllScheduledSaleRep($stmt){
            $arrayAllScheduledSaleRep = [];
        while ($row1 = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $obj = new stdClass;
            $obj->saleRepToken = $row1['saleRepToken'];
            $obj->salesRepName = $row1['salesRepName'];
            $obj->schedule_date = $row1['schedule_date'];
            $obj->state_name = $row1['state_name'];
            $obj->region_name = $row1['region_name'];
            // $obj->date_time = nl2br(date("d/m/Y \n h:i A",strtotime($row1['date_time'])));
            array_push($arrayAllScheduledSaleRep, $obj);
        }
        return $arrayAllScheduledSaleRep;
        }

        //salerep particular area
        function salesRepArea(){
            $query = "SELECT
                    `employees__state`.`state_name`,
                    `employees__state`.`state_token`,
                    `region`.`token` AS `region_token`,
                    `region`.`region_name`,
                    GROUP_CONCAT(
                        CONCAT(
                            `area`.`area_token`,
                            '&&&',
                            `area`.`area_name`
                        ),
                        '***'
                    ) AS `areas`
                FROM
                    `employees__state`
                INNER JOIN `schedule_sales_rep` ON `employees__state`.`state_token` = `schedule_sales_rep`.`state_token`
                INNER JOIN `region` ON `region`.`token` = `schedule_sales_rep`.`region_token`
                INNER JOIN `area` ON `area`.`area_token` = `schedule_sales_rep`.`area_token`
                WHERE
                    `schedule_sales_rep`.`sales_rep_token` = ? AND `schedule_sales_rep`.`status` = '1' AND `schedule_sales_rep`.`schedule_date` = ?";
                    $stmt = $this->conn->prepare( $query );
                    $stmt->bindParam(1, $this->salesReoToken);
                    $stmt->bindParam(2, $this->schedule_date);
                    $stmt->execute();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        $obj1 = new StdClass();
                        $obj1->state_name  = $row["state_name"];
                        $obj1->state_token = $row["state_token"];
                        $obj1->region_token = $row["region_token"];
                        $obj1->region_name = $row["region_name"];
                        $details = rtrim($row["areas"], '***');
                        $area_detail = explode('***,', $details);
                        $modules = [];
                        foreach($area_detail as $area_data){
                            $obj2 = new stdClass();
                            $ar_data = explode('&&&', $area_data);
                            $obj2->area_id = $ar_data[0];
                            $obj2->area_name = $ar_data[1];
                            array_push($modules, $obj2);
                        }
                        $obj1->modules_data = $modules;
                    }
                return $obj1;
        }
        //updatesales rep schedule
        function updateSalesRepStatus(){
            $query = "UPDATE `schedule_sales_rep` SET `status`= '2' WHERE `sales_rep_token` = ? AND `schedule_date` = ?";
            $stmt = $this->conn->prepare( $query );
            $stmt->bindParam(1, $this->salesRepToken);
            $stmt->bindParam(2, $this->schedule_date);
            if($stmt->execute()){
                return true;
             }else{
                return false;
             }
        }
        function updateSalesRepSchedule(){
            $salesRepToken = $this->salesRepToken;
            $date = $this->schedule_date;
            $areaToken = $this->areaToken;
            $stateToken = $this->stateToken;
            $regionToken = $this->regionToken;
            foreach($areaToken as $area_token){
                $inserts[] = "('$salesRepToken','$date','$stateToken','$regionToken','$area_token')";
            }
            $query = "INSERT INTO `schedule_sales_rep`(`sales_rep_token`, `schedule_date`, `state_token`, `region_token`, `area_token`) VALUES ".implode(", ", $inserts);
            $stmt = $this->conn->prepare( $query );
            if($stmt->execute()){
                return true;
             }else{
                return false;
             }
        }

        //send Login Creditals
function sendOTP($distributor_mobile,$distributor_name,$distributor_email,$pwd) {
    // $link_new = mysqli_connect('localhost','powersoap_dev','=Kb9PetRpam2','powersoap_dev');
    // $indiaDateTime_new = date("Y-m-d H:i:s");
     // Collecting the variables to be sent in send otp server call
       // $url = "https://apii.msg91.com/api/v5/flow?authkey=380803AF0dsqJz8g62f75785P1&country=91&mobile=$distributor_mobile&name=$distributor_name&email=$distributor_email&password=$pwd&template_id=1707166556636634604";
   

       // Creating cURL to hit the url and get the response
       $curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://apii.msg91.com/api/v5/flow/",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => "{\n  \"flow_id\": \"6347d2f8694f4e16e040bf92\",\n  \"recipients\": [\n    {\n      \"name\":\"$distributor_name\",   \n      \"mobiles\": \"91$distributor_mobile\",\n      \"email\": \"$distributor_email\",\n      \"password\": \"$pwd\"\n    }\n  ]\n}",
  CURLOPT_HTTPHEADER => [
    "authkey: 380803AF0dsqJz8g62f75785P1",
    "content-type: application/json"
  ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

}
//area view
function countArea(){
    $query="SELECT area_token FROM `area`";
    $stmt=$this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
}
function areaOverAll(){
    $query="SELECT
    area.area_token,
    area.area_name,
    region.region_name
FROM
    `area`
JOIN region ON area.region_token = region.token
WHERE
    area.state_token = ?  AND area.region_token = ?";
    $stmt=$this->conn->prepare($query);
    $stmt->bindParam(1,$this->state_token);
    $stmt->bindParam(2,$this->region_token);
    $stmt->execute();
    return $stmt;
}
// function fetchOverAllArea($stmt){
//     $data = array();
//     $slno = $this->rowStart;
//         while($row= $stmt->fetch(PDO::FETCH_ASSOC)){
//             $slno++;
//             $data[]=array(
//             "area_token"=>$row["area_token"],
//             "slno"=>$slno,
//              "area_name"=>$row["area_name"]
//             );
//         }
//     return $data;
// }
function updateAreaData(){
    $query="UPDATE `area` SET `area_name`=:area ,`state_token`=:state_token ,`region_token`=:region_token WHERE `area_token`=:area_token";
    $stmt=$this->conn->prepare($query);
    $stmt->bindParam('area',$this->area_name);
    $stmt->bindParam('state_token',$this->state_token);
    $stmt->bindParam('region_token',$this->region_token);
    $stmt->bindParam('area_token',$this->area_token);
    if($stmt->execute()){
        return true;
     }else{
        return false;
     }
 }

 function select_employee_area(){
    $query ="SELECT area.area_name,area.area_token FROM `region` INNER join area ON region.token=area.region_token WHERE region.token= ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1,$this->region_token);
    $stmt->execute();
    return $stmt;

 }

 function areaview_Insert($indiaDateTime){
        $query="INSERT INTO `area`  SET `state_token`=:state_token,`region_token`=:region_token,`area_token`=:area_token,`area_name`=:area,`datetime`='$indiaDateTime'";
        $stmt=$this->conn->prepare($query);
        $stmt->bindParam('state_token', $this->state_token);
        $stmt->bindParam('region_token', $this->region_token);
        $stmt->bindParam('area_token', $this->area_token);
        $stmt->bindParam('area', $this->area);
        $stmt->execute();
        return true;
 }

 function select_edit_employee_area(){
    $query ="SELECT
    employees.area_token AS one_area,
    area.area_name AS area_name,
    area.area_token,
    region.token AS region_id
FROM
    area
INNER JOIN region ON region.token = area.region_token
INNER JOIN employees ON employees.region_id = area.region_token
WHERE
    employees.token = ? AND region.token=?";
    $stmt = $this->conn->prepare($query);
    //$stmt->bindParam(1,$this->region_token);
    $stmt->bindParam(1,$this->employeeToken);
    $stmt->bindParam(2,$this->region_token);
    $stmt->execute();
    return $stmt;

 }
 //schedule pdf
 function allScheduleListPdf(){
    $query="SELECT
    `employees`.`token` AS `saleRepToken`,
    `employees`.`name` AS `salesRepName`,
    `schedule_sales_rep`.`schedule_date`,
    `employees__state`.`state_name`,
    `region`.`region_name`,
    GROUP_CONCAT(area.area_name)AS area
FROM
    `employees`
INNER JOIN `schedule_sales_rep` ON `employees`.`token` = `schedule_sales_rep`.`sales_rep_token`
INNER JOIN `employees__state` ON `employees__state`.`state_token` = `schedule_sales_rep`.`state_token`
INNER JOIN `area` ON `area`.`area_token` = `schedule_sales_rep`.`area_token`
INNER JOIN `region` ON `region`.`token` = `schedule_sales_rep`.`region_token`
WHERE
    `schedule_sales_rep`.`status` = 1
GROUP BY
    `schedule_sales_rep`.`sales_rep_token`,
    `schedule_sales_rep`.`schedule_date`";
    $stmt=$this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
 }
 function admin_view_stock(){
    $query="SELECT
    products.name AS item_name,
    products__category.name AS division,
    products.piece_count
FROM
    products
INNER JOIN products__category ON products.category_token = products__category.token
INNER JOIN employees__division_mapping ON employees__division_mapping.division_token = products__category.token
WHERE
    employees__division_mapping.employee_token = ?";

    $stmt=$this->conn->prepare($query);
    $stmt->bindParam(1,$this->distributor_token);
    $stmt->execute();
    return $stmt;
    $db = null;

}
}
?>