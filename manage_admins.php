<?php
require_once 'includes/db.php';

echo "MediCare Hospital - Admin User Management\n";
echo "=========================================\n\n";

if ($argc < 2) {
    echo "Usage: php manage_admins.php <command> [options]\n\n";
    echo "Commands:\n";
    echo "  list                    - List all admin users\n";
    echo "  add <username> <email>  - Add new admin user\n";
    echo "  remove <username>       - Remove admin user\n";
    echo "  reset-password <username> - Reset password for admin user\n";
    echo "  unlock <username>       - Unlock locked admin account\n\n";
    echo "Examples:\n";
    echo "  php manage_admins.php list\n";
    echo "  php manage_admins.php add john.doe john.doe@hospital.com\n";
    echo "  php manage_admins.php remove old.admin\n";
    exit(1);
}

$command = $argv[1];

switch ($command) {
    case 'list':
        listAdmins();
        break;

    case 'add':
        if ($argc < 4) {
            echo "Error: Please provide username and email\n";
            echo "Usage: php manage_admins.php add <username> <email>\n";
            exit(1);
        }
        addAdmin($argv[2], $argv[3]);
        break;

    case 'remove':
        if ($argc < 3) {
            echo "Error: Please provide username\n";
            echo "Usage: php manage_admins.php remove <username>\n";
            exit(1);
        }
        removeAdmin($argv[2]);
        break;

    case 'reset-password':
        if ($argc < 3) {
            echo "Error: Please provide username\n";
            echo "Usage: php manage_admins.php reset-password <username>\n";
            exit(1);
        }
        resetPassword($argv[2]);
        break;

    case 'unlock':
        if ($argc < 3) {
            echo "Error: Please provide username\n";
            echo "Usage: php manage_admins.php unlock <username>\n";
            exit(1);
        }
        unlockAdmin($argv[2]);
        break;

    default:
        echo "Error: Unknown command '$command'\n";
        exit(1);
}

function listAdmins() {
    global $conn;

    $result = $conn->query("SELECT id, username, email, full_name, status, last_login, login_attempts FROM admin_users ORDER BY username");

    if ($result && $result->num_rows > 0) {
        echo "Current Admin Users:\n";
        echo "--------------------\n";
        while ($row = $result->fetch_assoc()) {
            echo "ID: {$row['id']}\n";
            echo "Username: {$row['username']}\n";
            echo "Email: {$row['email']}\n";
            echo "Full Name: {$row['full_name']}\n";
            echo "Status: {$row['status']}\n";
            echo "Last Login: " . ($row['last_login'] ?? 'Never') . "\n";
            echo "Login Attempts: {$row['login_attempts']}\n";
            echo "--------------------\n";
        }
    } else {
        echo "No admin users found.\n";
    }
}

function addAdmin($username, $email) {
    global $conn;

    // Check if user already exists
    $stmt = $conn->prepare("SELECT id FROM admin_users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo "Error: Admin user with this username or email already exists.\n";
        $stmt->close();
        return;
    }
    $stmt->close();

    // Generate temporary password
    $temp_password = generateSecurePassword();
    $password_hash = password_hash($temp_password, PASSWORD_DEFAULT);
    $full_name = ucwords(str_replace(['.', '_'], ' ', $username));

    $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, email, full_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $password_hash, $email, $full_name);

    if ($stmt->execute()) {
        echo "Admin user '$username' added successfully!\n";
        echo "Temporary password: $temp_password\n";
        echo "Please change the password after first login.\n";
        echo "Email: $email\n";
        echo "Full Name: $full_name\n";
    } else {
        echo "Error adding admin user: " . $stmt->error . "\n";
    }

    $stmt->close();
}

function removeAdmin($username) {
    global $conn;

    $stmt = $conn->prepare("DELETE FROM admin_users WHERE username = ? AND username != 'admin'");
    $stmt->bind_param("s", $username);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Admin user '$username' removed successfully.\n";
        } else {
            echo "Admin user '$username' not found or cannot be removed (default admin).\n";
        }
    } else {
        echo "Error removing admin user: " . $stmt->error . "\n";
    }

    $stmt->close();
}

function resetPassword($username) {
    global $conn;

    $temp_password = generateSecurePassword();
    $password_hash = password_hash($temp_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE admin_users SET password_hash = ?, login_attempts = 0, locked_until = NULL WHERE username = ?");
    $stmt->bind_param("ss", $password_hash, $username);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Password reset successfully for '$username'.\n";
            echo "New temporary password: $temp_password\n";
            echo "Please change the password after login.\n";
        } else {
            echo "Admin user '$username' not found.\n";
        }
    } else {
        echo "Error resetting password: " . $stmt->error . "\n";
    }

    $stmt->close();
}

function unlockAdmin($username) {
    global $conn;

    $stmt = $conn->prepare("UPDATE admin_users SET login_attempts = 0, locked_until = NULL WHERE username = ?");
    $stmt->bind_param("s", $username);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Admin account '$username' unlocked successfully.\n";
        } else {
            echo "Admin user '$username' not found.\n";
        }
    } else {
        echo "Error unlocking admin account: " . $stmt->error . "\n";
    }

    $stmt->close();
}

function generateSecurePassword($length = 12) {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $password;
}

$conn->close();
?>