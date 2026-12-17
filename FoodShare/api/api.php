<?php
ini_set("display_errors", "0");
error_reporting(E_ALL);
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/db_connect.php";

$schemas = [
"FOOD_PROVIDER"=>["PROVIDER_ID","P_NAME","PHONE_NO","EMAIL"],
"FOOD_ITEM"=>["FOOD_ID","CATEGORY_ID","FOOD_NAME"],
"FOOD_CATEGORY"=>["CATEGORY_ID","C_NAME","C_DESCRIPTION"],
"DELIVERY_ATTEMPT"=>["TRACKING_NO","ATTEMPT_NO","ATTEMPT_DATE"],
"NGO"=>["NGO_ID","NGO_NAME","PHONE_NO","REG_NO"],
"PROVIDER_LOCATION"=>["LOC_ID","PROVIDER_ID","ADDRESS","CITY"],
"NGO_BRANCH"=>["BRANCH_ID","NGO_ID","BRANCH_NAME","CITY"],
"DONATION"=>["DONATION_ID","PROVIDER_ID","LOCATION_ID","DONATION_DATE","DONATION_STATUS"],
"DONATION_ITEM"=>["DONATION_ITEM_ID","DONATION_ID","FOOD_ITEM_ID","QUANTITY_AVAILABLE","EXPIRY_DATE"],
"VEHICLE"=>["VEHICLE_ID","VEHICLE_TYPE","REGISTRATION_NUMBER","CAPACITY","AVAILABILITY_STATUS"],
"COLLECTION"=>["COLLECTION_ID","DONATION_ID","VEHICLE_ID","SCHEDULED_PICKUP","COLLECTION_STATUS"],
"DONATION_ALLOCATION"=>["ALLOCATION_ID","DONATION_ITEM_ID","REQUEST_ITEM_ID","QUANTITY_ALLOCATED","ALLOCATION_STATUS"],
"QUALITY_INSPECTION"=>["INSPECTION_ID","DONATION_ITEM_ID","INSPECTION_DATE","INSPECTION_RESULT","INSPECTOR_NOTES"],
"COLLECTION_ASSIGNMENT"=>["VOLUNTEER_ID","FIRST_NAME","LAST_NAME","PHONE_NUMBER","AVAILABILITY_STATUS"],
"STORAGE_FACILITY"=>["FACILITY_ID","FACILITY_NAME","CITY"],
"FOOD_REQUEST"=>["REQUEST_ID","BRANCH_ID","REQUEST_DATE","REQUIRED_BY_DATE","REQUEST_STATUS","PRIORITY_LEVEL"],
"REQUEST_ITEM"=>["REQUEST_ITEM_ID","REQUEST_ID","FOOD_ITEM_ID","QUANTITY_REQUESTED","PRIORITY_LEVEL"],
"DISTRIBUTION"=>["DISTRIBUTION_ID","BRANCH_ID","DISTRIBUTION_DATE","DISTRIBUTION_TYPE","DISTRIBUTION_STATUS"],
"DISTRIBUTION_ITEM"=>["DISTRIBUTION_ITEM_ID","DISTRIBUTION_ID","BENEFICIARY_ID","ALLOCATION_ID","QUANTITY_DISTRIBUTED"],
"FEEDBACK"=>["FEEDBACK_ID","DISTRIBUTION_ID","BENEFICIARY_ID","RATING","COMMENTS"]
];
function respond($data,$code=200){http_response_code($code);echo json_encode($data);exit;}
$table=strtoupper($_GET["table"]??"");
if(!isset($schemas[$table])) respond(["success"=>false,"message"=>"Unknown table."],400);
$action=$_GET["action"]??"";
if($action==="list"){
  $cols=implode(", ",$schemas[$table]);
  $sql="SELECT ".$cols." FROM ".$table;
  $st=oci_parse($conn,$sql);
  if(!oci_execute($st)){$e=oci_error($st);respond(["success"=>false,"message"=>$e["message"]],400);}
  $rows=[];while($r=oci_fetch_assoc($st))$rows[]=$r;
  oci_free_statement($st);respond(["success"=>true,"data"=>$rows]);
}
if($action==="count"){
  $st=oci_parse($conn,"SELECT COUNT(*) AS TOTAL FROM ".$table);
  if(!oci_execute($st)){$e=oci_error($st);respond(["success"=>false,"message"=>$e["message"]],400);}
  $r=oci_fetch_assoc($st);oci_free_statement($st);respond(["success"=>true,"count"=>(int)$r["TOTAL"]]);
}
if($action==="insert" && $_SERVER["REQUEST_METHOD"]==="POST"){
  $input=json_decode(file_get_contents("php://input"),true);
  if(!is_array($input))respond(["success"=>false,"message"=>"Invalid request data."],400);
  $allowed=$schemas[$table];$data=[];
  foreach($allowed as $col){if(array_key_exists($col,$input) && $input[$col]!=="" && $input[$col]!==null)$data[$col]=$input[$col];}
  if(!$data)respond(["success"=>false,"message"=>"Enter at least one field."],400);
  $cols=array_keys($data);$binds=[];$values=[];
  foreach($cols as $i=>$col){$bind=":b".$i;$binds[]=$bind;$values[$bind]=$data[$col];}
  $sql="INSERT INTO ".$table." (".implode(",",$cols).") VALUES (".implode(",",$binds).")";
  $st=oci_parse($conn,$sql);
  foreach($values as $b=>$v)oci_bind_by_name($st,$b,$values[$b]);
  if(oci_execute($st,OCI_COMMIT_ON_SUCCESS)){oci_free_statement($st);respond(["success"=>true,"message"=>"Record added successfully."]);}
  $e=oci_error($st);oci_free_statement($st);respond(["success"=>false,"message"=>$e["message"]],400);
}
respond(["success"=>false,"message"=>"Unsupported action."],400);
?>