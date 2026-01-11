<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

$file = "gate_entries.csv";

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=gate_entries.csv");

readfile($file);
exit();
