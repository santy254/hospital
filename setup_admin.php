<?php
require_once 'includes/db.php';

echo "Setting up admin authentication system...\n";
echo "==========================================\n\n";

// Create admin_users table if it doesn't exist
$table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
if ($table_check->num_rows === 0) {
    echo "Creating admin_users table...\n";

    $create_table = "CREATE TABLE admin_users (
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

    if ($conn->query($create_table)) {
        echo "✅ Admin users table created successfully\n";
    } else {
        echo "❌ Failed to create table: " . $conn->error . "\n";
        exit(1);
    }
} else {
    echo "✅ Admin users table already exists\n";
}

// Check if default admin exists
$result = $conn->query("SELECT id FROM admin_users WHERE username = 'admin'");
if ($result->num_rows === 0) {
    echo "Creating default admin user...\n";

    $default_username = 'admin';
    $default_password = 'Admin@123!';
    $password_hash = password_hash($default_password, PASSWORD_DEFAULT);
    $default_email = 'admin@medicare.com';
    $default_name = 'System Administrator';

    $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, email, full_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $default_username, $password_hash, $default_email, $default_name);

    if ($stmt->execute()) {
        echo "✅ Default admin user created successfully!\n";
        echo "\n🔐 LOGIN CREDENTIALS:\n";
        echo "Username: admin\n";
        echo "Password: Admin@123!\n";
        echo "Email: admin@medicare.com\n";
        echo "\n⚠️  IMPORTANT: Change the default password after first login!\n";
    } else {
        echo "❌ Failed to create admin user: " . $stmt->error . "\n";
        exit(1);
    }
    $stmt->close();
} else {
    echo "✅ Default admin user already exists\n";
    echo "\n🔐 LOGIN CREDENTIALS:\n";
    echo "Username: admin\n";
    echo "Password: Admin@123!\n";
    echo "\nIf you're having login issues, try:\n";
    echo "php manage_admins.php reset-password admin\n";
}

$conn->close();
echo "\nSetup completed successfully! 🎉\n";
?>