<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.' . PHP_EOL);
}

require_once __DIR__ . '/../includes/db.php';

$stmt = $conn->prepare(
    "UPDATE listings
        SET status = 'deleted'
      WHERE status = 'active'
        AND expires_at < NOW()"
);
$stmt->execute();
$expired = $stmt->affected_rows;
$stmt->close();

echo '[' . date('Y-m-d H:i:s') . '] Expired listings deleted: ' . $expired . PHP_EOL;
