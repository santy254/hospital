<?php
require_once 'includes/db.php';

echo "Checking admin authentication system...\n";
echo "=======================================\n\n";

// Check if admin_users table exists
$result = $conn->query("SHOW TABLES LIKE 'admin_users'");
if ($result->num_rows === 0) {
    echo "❌ admin_users table does not exist!\n";
    echo "Creating table...\n";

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
        echo "✅ Table created successfully\n";
    } else {
        echo "❌ Failed to create table: " . $conn->error . "\n";
        exit;
    }
} else {
    echo "✅ admin_users table exists\n";
}

// Check if default admin user exists
$result = $conn->query("SELECT * FROM admin_users WHERE username = 'admin'");
if ($result->num_rows === 0) {
    echo "❌ Default admin user does not exist!\n";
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
        echo "Username: $default_username\n";
        echo "Password: $default_password\n";
        echo "Email: $default_email\n";
    } else {
        echo "❌ Failed to create admin user: " . $stmt->error . "\n";
    }
    $stmt->close();
} else {
    $admin = $result->fetch_assoc();
    echo "✅ Default admin user exists\n";
    echo "Username: {$admin['username']}\n";
    echo "Email: {$admin['email']}\n";
    echo "Status: {$admin['status']}\n";
    echo "Login attempts: {$admin['login_attempts']}\n";

    if ($admin['locked_until'] && strtotime($admin['locked_until']) > time()) {
        echo "⚠️  Account is locked until: {$admin['locked_until']}\n";
    }

    // Test password verification
    $test_password = 'Admin@123!';
    if (password_verify($test_password, $admin['password_hash'])) {
        echo "✅ Password verification works\n";
    } else {
        echo "❌ Password verification failed!\n";
        echo "Rehashing password...\n";

        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admin_users SET password_hash = ? WHERE username = 'admin'");
        $stmt->bind_param("s", $new_hash);
        if ($stmt->execute()) {
            echo "✅ Password rehashed successfully\n";
        } else {
            echo "❌ Failed to rehash password: " . $stmt->error . "\n";
        }
        $stmt->close();
    }
}

echo "\nLogin credentials:\n";
echo "Username: admin\n";
echo "Password: Admin@123!\n";
echo "\nIf you're still having issues, try resetting the password:\n";
echo "php manage_admins.php reset-password admin\n";

$conn->close();
?>