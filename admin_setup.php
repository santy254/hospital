<?php
require_once 'includes/db.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_table') {
        // Create admin_users table
        $create_table = "CREATE TABLE IF NOT EXISTS admin_users (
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
            $message = "Admin users table created successfully!";
            $success = true;
        } else {
            $message = "Error creating table: " . $conn->error;
        }
    } elseif ($action === 'create_admin') {
        // Check if table exists
        $table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
        if ($table_check->num_rows === 0) {
            $message = "Admin users table does not exist. Please create the table first.";
        } else {
            // Create default admin user
            $default_username = 'admin';
            $default_password = 'Admin@123!';
            $password_hash = password_hash($default_password, PASSWORD_DEFAULT);
            $default_email = 'admin@medicare.com';
            $default_name = 'System Administrator';

            // Check if admin already exists
            $check_stmt = $conn->prepare("SELECT id FROM admin_users WHERE username = ?");
            $check_stmt->bind_param("s", $default_username);
            $check_stmt->execute();
            if ($check_stmt->get_result()->num_rows > 0) {
                $message = "Admin user already exists!";
                $success = true;
            } else {
                $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, email, full_name) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $default_username, $password_hash, $default_email, $default_name);

                if ($stmt->execute()) {
                    $message = "Default admin user created successfully!<br>";
                    $message .= "<strong>Username:</strong> $default_username<br>";
                    $message .= "<strong>Password:</strong> $default_password<br>";
                    $message .= "<strong>Email:</strong> $default_email<br>";
                    $message .= "<em>Please save these credentials and change the password after login!</em>";
                    $success = true;
                } else {
                    $message = "Error creating admin user: " . $stmt->error;
                }
                $stmt->close();
            }
            $check_stmt->close();
        }
    } elseif ($action === 'unlock_admin') {
        $stmt = $conn->prepare("UPDATE admin_users SET login_attempts = 0, locked_until = NULL WHERE username = 'admin'");
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "Admin account unlocked successfully!";
                $success = true;
            } else {
                $message = "Admin user not found or not locked.";
            }
        } else {
            $message = "Error unlocking admin account: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Check current status
$table_exists = false;
$admin_exists = false;
$admin_locked = false;

$table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
$table_exists = $table_check->num_rows > 0;

if ($table_exists) {
    $admin_check = $conn->query("SELECT status, login_attempts, locked_until FROM admin_users WHERE username = 'admin'");
    if ($admin_check && $admin_check->num_rows > 0) {
        $admin_data = $admin_check->fetch_assoc();
        $admin_exists = true;
        $admin_locked = $admin_data['locked_until'] && strtotime($admin_data['locked_until']) > time();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - MediCare Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-100 p-8">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600 text-3xl mb-4 shadow-lg">🔧</div>
            <h1 class="text-2xl font-bold text-gray-900">Admin Setup</h1>
            <p class="text-gray-500 text-sm mt-1">Fix admin login issues</p>
        </div>

        <?php if (!empty($message)): ?>
        <div class="mb-6 p-4 rounded-xl <?php echo $success ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <div class="space-y-6">

            <!-- Status Check -->
            <div class="bg-slate-50 rounded-xl p-6">
                <h3 class="font-semibold text-gray-800 mb-4">System Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Admin Users Table:</span>
                        <span class="inline-flex items-center gap-2 text-sm px-3 py-1 rounded-full font-medium <?php echo $table_exists ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'; ?>">
                            <span class="w-2 h-2 rounded-full <?php echo $table_exists ? 'bg-green-500' : 'bg-red-500'; ?>"></span>
                            <?php echo $table_exists ? 'Exists' : 'Missing'; ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Default Admin User:</span>
                        <span class="inline-flex items-center gap-2 text-sm px-3 py-1 rounded-full font-medium <?php echo $admin_exists ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'; ?>">
                            <span class="w-2 h-2 rounded-full <?php echo $admin_exists ? 'bg-green-500' : 'bg-red-500'; ?>"></span>
                            <?php echo $admin_exists ? 'Exists' : 'Missing'; ?>
                        </span>
                    </div>
                    <?php if ($admin_exists): ?>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Account Status:</span>
                        <span class="inline-flex items-center gap-2 text-sm px-3 py-1 rounded-full font-medium <?php echo !$admin_locked ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                            <span class="w-2 h-2 rounded-full <?php echo !$admin_locked ? 'bg-green-500' : 'bg-yellow-500'; ?>"></span>
                            <?php echo !$admin_locked ? 'Active' : 'Locked'; ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-4">
                <?php if (!$table_exists): ?>
                <form method="POST" class="bg-white border border-slate-200 rounded-xl p-6">
                    <h4 class="font-medium text-gray-800 mb-3">Create Admin Users Table</h4>
                    <p class="text-sm text-gray-600 mb-4">The admin_users table is required for secure authentication.</p>
                    <button type="submit" name="action" value="create_table" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-xl font-medium transition">
                        Create Table
                    </button>
                </form>
                <?php endif; ?>

                <?php if ($table_exists && !$admin_exists): ?>
                <form method="POST" class="bg-white border border-slate-200 rounded-xl p-6">
                    <h4 class="font-medium text-gray-800 mb-3">Create Default Admin User</h4>
                    <p class="text-sm text-gray-600 mb-4">Create the default admin user to access the system.</p>
                    <button type="submit" name="action" value="create_admin" class="w-full bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded-xl font-medium transition">
                        Create Admin User
                    </button>
                </form>
                <?php endif; ?>

                <?php if ($admin_locked): ?>
                <form method="POST" class="bg-white border border-slate-200 rounded-xl p-6">
                    <h4 class="font-medium text-gray-800 mb-3">Unlock Admin Account</h4>
                    <p class="text-sm text-gray-600 mb-4">The admin account is currently locked due to too many failed login attempts.</p>
                    <button type="submit" name="action" value="unlock_admin" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white text-sm px-4 py-2 rounded-xl font-medium transition">
                        Unlock Account
                    </button>
                </form>
                <?php endif; ?>
            </div>

            <!-- Login Info -->
            <?php if ($admin_exists && !$admin_locked): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h4 class="font-medium text-blue-800 mb-3">Login Credentials</h4>
                <div class="space-y-2 text-sm text-blue-700">
                    <p><strong>Username:</strong> admin</p>
                    <p><strong>Password:</strong> Admin@123!</p>
                    <p><strong>Email:</strong> admin@medicare.com</p>
                </div>
                <p class="text-xs text-blue-600 mt-3">
                    ⚠️ <strong>Important:</strong> Change the default password immediately after logging in!
                </p>
                <div class="mt-4">
                    <a href="login.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-xl font-medium transition">
                        Go to Login
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>