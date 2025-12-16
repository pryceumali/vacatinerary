<?php
session_start();

$serverName = "localhost\\SQLEXPRESS";
$connectionOptions = array(
    "Database" => "DLSU",
    "TrustServerCertificate" => true
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
