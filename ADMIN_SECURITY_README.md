# MediCare Hospital Management System - Admin Security

## Secure Admin Authentication System

The system now uses a secure database-backed authentication system instead of hardcoded credentials.

### Default Admin Account

**Username:** admin
**Password:** Admin@123!
**Email:** admin@medicare.com

⚠️ **IMPORTANT:** Change the default password immediately after first login!

### Security Features

- **Password Hashing:** All passwords are securely hashed using bcrypt
- **Account Lockout:** Accounts are locked for 15 minutes after 5 failed login attempts
- **Session Security:** Proper session management with regeneration
- **Security Headers:** Protection against common web vulnerabilities
- **Multi-Admin Support:** Multiple admin users can be created

### Managing Admin Users

Use the `manage_admins.php` script to manage admin users:

```bash
# List all admin users
php manage_admins.php list

# Add a new admin user
php manage_admins.php add john.doe john.doe@hospital.com

# Remove an admin user (cannot remove default 'admin')
php manage_admins.php remove old.admin

# Reset password for an admin user
php manage_admins.php reset-password john.doe

# Unlock a locked admin account
php manage_admins.php unlock john.doe
```

### Database Schema

The `admin_users` table includes:
- `id` - Primary key
- `username` - Unique username
- `password_hash` - Bcrypt hashed password
- `email` - Admin email
- `full_name` - Full name
- `role` - User role (default: 'admin')
- `status` - Account status ('active'/'inactive')
- `created_at` - Account creation timestamp
- `last_login` - Last login timestamp
- `login_attempts` - Failed login attempt counter
- `locked_until` - Account lockout timestamp

### Security Best Practices

1. **Change Default Password:** Immediately change the default admin password
2. **Use Strong Passwords:** Enforce complex passwords for all admin accounts
3. **Regular Monitoring:** Monitor login attempts and account activity
4. **Session Timeout:** Consider implementing automatic session timeout
5. **HTTPS:** Always use HTTPS in production
6. **Regular Backups:** Backup the admin_users table regularly

### Login Process

1. User enters username and password
2. System checks if account exists and is active
3. System verifies password hash
4. System checks for account lockout
5. On success: session is created, login attempts reset
6. On failure: login attempts incremented, potential account lockout

### Troubleshooting

- **Account Locked:** Use `php manage_admins.php unlock <username>`
- **Forgot Password:** Use `php manage_admins.php reset-password <username>`
- **Cannot Login:** Check account status and login attempts

### Production Deployment

Before deploying to production:
1. Change all default passwords
2. Remove or secure the `manage_admins.php` script
3. Enable HTTPS
4. Configure proper session settings
5. Set up monitoring and logging