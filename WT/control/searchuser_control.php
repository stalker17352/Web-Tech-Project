<?php
include "../model/db.php";
session_start();

if (isset($_GET["searchkey"])) {
    header("Content-Type: application/json");
    $sellers = array();

    if (isset($_SESSION["email"])) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $result = $mydb->searchSeller($conobj, trim($_GET["searchkey"]));
        while ($row = $result->fetch_assoc()) {
            $sellers[] = $row;
        }
        $mydb->closeConn($conobj);
    }
    echo json_encode($sellers);
}
?>
