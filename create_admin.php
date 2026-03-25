<?php
require_once 'includes/db.php';

echo "Creating default admin user...\n";

// First, ensure the table exists
$table_sql = "CREATE TABLE IF NOT EXISTS admin_users (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username varchar(50) NOT NULL UNIQUE,
    password_hash varchar(255) NOT NULL,
    email varchar(100) NOT NULL,
    full_name varchar(100) NOT NULL,
    role varchar(20) DEFAULT 'admin',
    status enum('active','inactive') DEFAULT 'active',
    created_at timestamp DEFAULT CURRENT_TIMESTAMP,
    last_login timestamp NULL,
    login_attempts int(11) DEFAULT 0,
    locked_until timestamp NULL
)";

if ($conn->query($table_sql)) {
    echo "Table ready.\n";
} else {
    die("Table creation failed: " . $conn->error . "\n");
}

// Check if admin already exists
$result = $conn->query("SELECT id FROM admin_users WHERE username = 'admin'");
if ($result->num_rows > 0) {
    echo "Admin user already exists. Updating password...\n";
    $password_hash = password_hash('Admin@123!', PASSWORD_DEFAULT);
    $conn->query("UPDATE admin_users SET password_hash = '$password_hash', login_attempts = 0, locked_until = NULL WHERE username = 'admin'");
} else {
    // Insert new admin user
    $username = 'admin';
    $password = 'Admin@123!';
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $email = 'admin@medicare.com';
    $full_name = 'System Administrator';

    $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, email, full_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $password_hash, $email, $full_name);

    if ($stmt->execute()) {
        echo "✅ Admin user created successfully!\n";
    } else {
        echo "❌ Failed to create admin user: " . $stmt->error . "\n";
    }
    $stmt->close();
}

echo "\n🔐 LOGIN CREDENTIALS:\n";
echo "Username: admin\n";
echo "Password: Admin@123!\n";
echo "\nYou can now log in with these credentials.\n";

$conn->close();
?>