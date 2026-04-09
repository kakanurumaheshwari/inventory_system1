<?php
require_once 'db.php';

$stmt = $pdo->query('SELECT username, password FROM users');
while($row = $stmt->fetch()) {
    echo "Username: " . $row['username'] . ", Password hash: " . $row['password'] . "\n";
    
    // Test password verification
    if ($row['username'] === 'admin') {
        if (password_verify('admin123', $row['password'])) {
            echo "  -> admin123 matches!\n";
        }
        if (password_verify('admin', $row['password'])) {
            echo "  -> admin matches!\n";
        }
    }
    if ($row['username'] === 'user') {
        if (password_verify('user123', $row['password'])) {
            echo "  -> user123 matches!\n";
        }
        if (password_verify('user', $row['password'])) {
            echo "  -> user matches!\n";
        }
    }
}
?>
