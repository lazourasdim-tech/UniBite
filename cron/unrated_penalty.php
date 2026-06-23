<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

set_time_limit(300);

if (php_sapi_name() !== 'cli' && $_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    die("Unauthorized: Cron tasks are restricted to internal system execution environments.\n");
}

echo "Starting execution round for Unrated Meal Penalties: " . date('Y-m-d H:i:s') . "\n";

$sql = "SELECT r.id, r.consumer_id, r.rate_deadline
          FROM requests r
         WHERE r.status = 'picked_up'
           AND r.rate_deadline < NOW()
           AND r.id NOT IN (SELECT request_id FROM ratings)
           AND r.id NOT IN (SELECT related_request_id FROM point_transactions WHERE reason = 'unrated_penalty')";

$result = $conn->query($sql);
$penaltiesApplied = 0;

if ($result && $result->num_rows > 0) {
    echo "Found " . $result->num_rows . " request records matching breach criteria.\n";

    while ($row = $result->fetch_assoc()) {
        $requestId  = (int)$row['id'];
        $consumerId = (int)$row['consumer_id'];

        echo "Processing penalty for Request ID: {$requestId} -> Consumer ID: {$consumerId}... ";

        $success = addPoints($consumerId, -1, 'unrated_penalty', $requestId);

        if ($success) {
            echo "SUCCESS: 1 point deducted.\n";
            $penaltiesApplied++;
        } else {
            echo "FAILED: Points cannot drop below absolute zero constraints.\n";
        }
    }
} else {
    echo "No non-compliant requests were discovered during this execution loop.\n";
}

echo "Execution round finalized. Total penalties successfully processed: {$penaltiesApplied}\n";
