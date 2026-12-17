<?php
// Enter your Oracle SYSTEM password locally. Never upload this file publicly.
$conn = oci_connect("SYSTEM", "Rifza103946", "localhost/XE", "AL32UTF8");
if (!$conn) {
    $e = oci_error();
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode(["success" => false, "message" => $e["message"]]);
    exit;
}
?>