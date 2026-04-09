# MyNotes Database Servlet

This is a Java servlet application that provides user registration, login, and note-taking functionality with database persistence.

## Features

- User registration and login
- Session management
- Note creation and deletion
- Database persistence for users and notes

## Prerequisites

- MySQL Server installed and running
- MySQL Connector/J JDBC driver
- Apache Tomcat 9

## Database Setup

1. **Install MySQL Server** (if not already installed):
   ```bash
   sudo apt update
   sudo apt install mysql-server
   sudo systemctl start mysql
   sudo systemctl enable mysql
   ```

2. **Secure MySQL installation** (optional but recommended):
   ```bash
   sudo mysql_secure_installation
   ```

3. **Create database and tables**:
   ```bash
   mysql -u root -p
   ```
   Then run:
   ```sql
   CREATE DATABASE IF NOT EXISTS notesdb;
   USE notesdb;

   CREATE TABLE IF NOT EXISTS users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   CREATE TABLE IF NOT EXISTS notes (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL,
       note TEXT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE
   );
   ```

   Or use the provided script:
   ```bash
   mysql -u root -p < database_setup.sql
   ```

4. **Update database credentials** in `WEB-INF/classes/DatabaseUtil.java`:
   - Change the URL, USER, PASSWORD constants to match your MySQL setup

## JDBC Driver Setup

1. **Download MySQL Connector/J**:
   - Go to: https://dev.mysql.com/downloads/connector/j/
   - Download the ZIP archive
   - Extract `mysql-connector-java-x.x.x.jar`

2. **Copy JDBC driver to application**:
   ```bash
   cp mysql-connector-java-x.x.x.jar WEB-INF/lib/
   ```

## Deployment

The application is deployed in Tomcat at `/opt/tomcat9/webapps/mynotesdbservlet/`

1. **Start Tomcat**:
   ```bash
   cd /opt/tomcat9/bin
   ./startup.sh
   ```

2. **Access the application**:
   - Main page: `http://localhost:8080/mynotesdbservlet/`
   - Registration: `http://localhost:8080/mynotesdbservlet/register.html`
   - Login: `http://localhost:8080/mynotesdbservlet/login.html`

## Database Schema

### users table
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- username (VARCHAR(50), UNIQUE, NOT NULL)
- password (VARCHAR(255), NOT NULL)
- created_at (TIMESTAMP)

### notes table
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- username (VARCHAR(50), NOT NULL, FOREIGN KEY to users.username)
- note (TEXT, NOT NULL)
- created_at (TIMESTAMP)

## Security Notes

- **Passwords are stored in plain text** (for demo purposes only!)
- **In production, implement password hashing** (e.g., bcrypt, PBKDF2)
- Consider using connection pooling (e.g., Apache DBCP, HikariCP)
- Add comprehensive input validation
- Use HTTPS in production
- Implement CSRF protection
- Add rate limiting for login attempts

## Troubleshooting

1. **JDBC Driver not found**: Ensure `mysql-connector-java-x.x.x.jar` is in `WEB-INF/lib/`
2. **Database connection failed**: Check MySQL is running and credentials are correct
3. **Access denied**: Ensure MySQL user has proper permissions on the `notesdb` database
4. **Port conflicts**: Ensure Tomcat (8080) and MySQL (3306) ports are available

## Alternative Database Options

For easier setup, you could modify `DatabaseUtil.java` to use:
- **H2 Database** (embedded, no separate server needed)
- **SQLite** (file-based, no server needed)
- **PostgreSQL** instead of MySQL