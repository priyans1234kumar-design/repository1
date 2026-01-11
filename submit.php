<?php
date_default_timezone_set("Asia/Kolkata");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

$name    = trim($_POST['name']);
$phone   = str_replace(" ", "", trim($_POST['phone']));
$address = trim($_POST['address']);
$purpose = trim($_POST['purpose']);
$date = date("Y-m-d");   // 2026-01-10
$time = date("H:i:s");   // 14:35:20


$filePath = __DIR__ . "/gate_entries.csv";

/* ===== DUPLICATE ENTRY CHECK (5 MIN) ===== */
$DUPLICATE_MINUTES = 10;

if (file_exists($filePath)) {
    $rows = array_map('str_getcsv', file($filePath));
    $rows = array_reverse($rows); // last entry first

    foreach ($rows as $index => $row) {
        if ($index === count($rows) - 1) continue; // skip header

        $savedPhone = $row[1] ?? "";
        $savedTime  = $row[4] ?? "";

        if ($savedPhone === $phone) {
            $diff = time() - strtotime($savedTime);
            if ($diff < ($DUPLICATE_MINUTES * 60)) {
                // Duplicate detected
                header("Location: success.html?status=duplicate");
                exit();
            }
            break; // last entry checked, no need to go further
        }
    }
}
/* ===== END DUPLICATE CHECK ===== */

$file = fopen($filePath, "a");

if (filesize($filePath) == 0) {
    fputcsv($file, ["Name", "Phone", "Address", "Purpose", "date","time"]);
}

fputcsv($file, [$name, $phone, $address, $purpose, $date, $time]);
fclose($file);

header("Location: success.html?status=success");
exit();
?>
