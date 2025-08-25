<?php
include 'db.php';

// Set headers to download file as CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=users_list.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Output column headings
fputcsv($output, ['ID', 'Name', 'Email', 'Role']);

// Fetch data
$result = $conn->query("SELECT id, name, email, role FROM users");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['name'], $row['email'], $row['role']]);
}

fclose($output);
exit();
