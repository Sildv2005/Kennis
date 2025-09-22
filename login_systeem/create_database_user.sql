-- Create the database (if not already created)
CREATE DATABASE IF NOT EXISTS login_systeem;

-- Create the user with a password
CREATE USER 'login_systeem'@'localhost' IDENTIFIED BY 'login_systeem';

-- Grant privileges only on this database
GRANT ALL PRIVILEGES ON login_systeem.* TO 'login_systeem'@'localhost';

-- Apply changes
FLUSH PRIVILEGES;ss