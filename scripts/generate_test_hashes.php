<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "This script is for command-line use only.\n";
    echo "Run it with:  php scripts/generate_test_hashes.php\n";
    exit(1);
}

const TEST_PASSWORD = 'unibite2025';

$testUsers = [
    'admin',
    'dimitris',
    'maria',
    'giannis',
];

$line = str_repeat('=', 60);
echo "\n$line\n";
echo "UniBite — Test User Password Hash Generator\n";
echo "$line\n";
echo "Common test password: " . TEST_PASSWORD . "\n";
echo "PHP version:          " . PHP_VERSION . "\n";
echo "Hash algorithm:       bcrypt (PASSWORD_DEFAULT)\n";
echo "$line\n\n";

$results = [];
$total   = count($testUsers);

foreach ($testUsers as $index => $username) {
    $position = ($index + 1) . "/$total";

    $hash = password_hash(TEST_PASSWORD, PASSWORD_DEFAULT);

    $ok = password_verify(TEST_PASSWORD, $hash);
    $status = $ok ? '✅ PASS' : '❌ FAIL';

    echo "[$position] Generating hash for: $username\n";
    echo "      Hash:         $hash\n";
    echo "      Verification: $status\n\n";

    if (!$ok) {
        fwrite(STDERR, "ABORT: password_verify failed for '$username'. ");
        fwrite(STDERR, "Check your PHP installation.\n");
        exit(2);
    }

    $results[$username] = $hash;
}

echo "$line\n";
echo "SQL UPDATE STATEMENTS (copy-paste into phpMyAdmin)\n";
echo "$line\n\n";

echo "USE unibite;\n\n";
foreach ($results as $username => $hash) {

    echo "UPDATE users SET password_hash = '$hash' WHERE username = '$username';\n";
}

echo "\n$line\n";
echo "Done! " . count($results) . " hashes generated and verified.\n";
echo "$line\n\n";

echo "Next step:\n";
echo "  1. Open phpMyAdmin → unibite database → SQL tab\n";
echo "  2. Paste the four UPDATE statements above\n";
echo "  3. Click 'Go' (or press Ctrl+Enter)\n";
echo "  4. You should see: 4 rows affected\n";
echo "  5. Try logging in at http://localhost/unibite/login.php\n";
echo "     with any username + password '" . TEST_PASSWORD . "'\n\n";
