<?php
function openDatabase() {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli('localhost', 'root', '', 'landhub_customer_test');
    $db->set_charset('utf8mb4');
    return $db;
}
// Prepared statements keep input separate from SQL.
function runQuery($db, $sql, $types = '', ...$values) {
    $stmt = $db->prepare($sql);
    if ($types !== '') $stmt->bind_param($types, ...$values);
    $stmt->execute();
    return $stmt;
}
function readRows($db, $sql, $types = '', ...$values) {
    $stmt = runQuery($db, $sql, $types, ...$values);
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}
function changeRows($db, $sql, $types = '', ...$values) {
    $stmt = runQuery($db, $sql, $types, ...$values);
    $count = $stmt->affected_rows;
    $stmt->close();
    return $count;
}
