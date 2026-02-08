Here's a comprehensive README file with all the commands properly formatted:
markdown

# CTF Database & Web Server Setup Guide

## Initial Setup Commands

### 1. Start Apache2 and MySQL Services
add to etc/hosts
127.0.0.1    site.htb
127.0.0.1    admin.site.htb

Create Virtual Hosts Configuration
bash

# Disable default site
sudo a2dissite 000-default.conf

# Create main site config
sudo nano /etc/apache2/sites-available/site.htb.conf
```
<VirtualHost *:80>
    ServerName site.htb
    ServerAdmin webmaster@site.htb
    DocumentRoot /var/www/html
    
    ErrorLog ${APACHE_LOG_DIR}/site_error.log
    CustomLog ${APACHE_LOG_DIR}/site_access.log combined
    
    <Directory /var/www/html>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

<VirtualHost *:80>
    ServerName admin.site.htb
    ServerAdmin admin@site.htb
    DocumentRoot /var/www/admin
    
    ErrorLog ${APACHE_LOG_DIR}/admin_error.log
    CustomLog ${APACHE_LOG_DIR}/admin_access.log combined
    
    <Directory /var/www/admin>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    <Directory /var/www/admin/uploads>
        Options -Indexes
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Enable Apache Modules & Sites
bash

# Enable required modules
sudo a2enmod rewrite
sudo a2enmod headers

# Enable the site
sudo a2ensite site.htb.conf

# Restart Apache
sudo systemctl restart apache2
```
```bash
# Start Apache2 web server
sudo systemctl start apache2

# Start MySQL/MariaDB service
sudo systemctl start mysql

# Enable services to start on boot (optional)
sudo systemctl enable apache2
sudo systemctl enable mysql

2. MySQL Root Login
bash

# Login as root with password
sudo mysql -u root -proot

3. Database Setup

After logging into MySQL:
sql

-- Show existing databases
show databases;

-- Create required databases
CREATE DATABASE IF NOT EXISTS admin_portal;
CREATE DATABASE IF NOT EXISTS ctf_db;

-- Verify creation
show databases;

Expected output:
text

+--------------------+
| Database           |
+--------------------+
| admin_portal       |
| ctf_db             |
| information_schema |
| mysql              |
| performance_schema |
| sys                |
+--------------------+
6 rows in set (0.001 sec)

4. Password Hash Generation

Generate a secure password hash using PHP:
bash

# Generate bcrypt hash for 'securecode123'
NEW_HASH=$(php -r "echo password_hash('securecode123', PASSWORD_BCRYPT, ['cost' => 12]);")
echo "New hash: $NEW_HASH"

# Save the hash for later use (example output)
# New hash: $2y$12$rs.d5jfP.60fHgA4E6y9f.n6fh9b/KizFQsyv7Aw51AR8UnOZt5TC

5. Update Admin Password Hash
bash

# Update password hash in admin_portal database
# IMPORTANT: Use single quotes and escape $ signs with backslash
sudo mysql -u root -proot -e "USE admin_portal; UPDATE admin_users SET password_hash='\$2y\$12\$rs.d5jfP.60fHgA4E6y9f.n6fh9b/KizFQsyv7Aw51AR8UnOZt5TC' WHERE username='admin'; SELECT '✓ Updated. Use password: securecode123' as message;"

6. Verify Hash Update
bash

# Check the updated hash
sudo mysql -u root -proot -e "
USE admin_portal;
SELECT 
    username,
    'securecode123' as expected_password,
    LENGTH(password_hash) as hash_length,
    CASE 
        WHEN password_hash LIKE '\$2y\$%' THEN '✓ VALID BCRYPT'
        ELSE '✗ INVALID FORMAT'
    END as hash_status
FROM admin_users;
"

Expected output:
text

+----------+-------------------+-------------+------------------+
| username | expected_password | hash_length | hash_status      |
+----------+-------------------+-------------+------------------+
| admin    | securecode123     |          60 | ✓ VALID BCRYPT   |
+----------+-------------------+-------------+------------------+

7. Password Verification Test
bash

# Verify the password matches the hash
php -r "
\$hash = '\$2y\$12\$rs.d5jfP.60fHgA4E6y9f.n6fh9b/KizFQsyv7Aw51AR8UnOZt5TC';
if (password_verify('securecode123', \$hash)) {
    echo '✓ Password: securecode123 matches this hash\n';
} else {
    echo '✗ Password does not match\n';
}
"

Expected output:
text

✓ Password: securecode123 matches this hash

Troubleshooting
If you get "Access denied" error:
bash

mysql -u root
# ERROR 1045 (28000): Access denied for user 'root'@'localhost'

Solution 1: Login with password
bash

# Always include password with command
sudo mysql -u root -proot

Solution 2: Reset password requirements (if needed)
sql

-- After logging in with sudo mysql -u root -proot
FLUSH PRIVILEGES;
ALTER USER 'root'@'localhost' IDENTIFIED BY '';
EXIT;

Quick Reference Commands
bash

# Restart services
sudo systemctl restart apache2
sudo systemctl restart mysql

# Check service status
sudo systemctl status apache2
sudo systemctl status mysql

# View error logs
sudo tail -f /var/log/apache2/error.log
sudo tail -f /var/log/mysql/error.log

# Quick login to MySQL
sudo mysql -u root -proot

Admin Credentials

    Username: admin

    Password: securecode123

    Hash: $2y$12$rs.d5jfP.60fHgA4E6y9f.n6fh9b/KizFQsyv7Aw51AR8UnOZt5TC

Notes

    Always escape $ signs in bash commands with backslash: \$

    Use single quotes around the hash value in SQL commands

    The bcrypt hash should be exactly 60 characters long

    Password verification is case-sensitive

text


This README file contains all the commands you need in a properly formatted markdown file. You can save it as `SETUP.md` or `README.md` in your project directory.

