# S5 Cluster Database & Web Service Application

This application demonstrates a high-availability architecture with load-balanced web services and replicated MySQL databases using Docker containers.

## Overview

This project consists of two main components:
1. **Database Cluster (`db/`)** - MySQL master-master replication with load balancing
2. **Web Service Cluster (`ws/`)** - Load-balanced PHP web servers with session management

## Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    Web Service Layer                         │
├─────────────────────────────────────────────────────────────┤
│  HAProxy (Port 8000)                                         │
│    ├─> PHP Server 1 (Port 8001)                             │
│    ├─> PHP Server 2 (Port 8002)                             │
│    └─> PHP Server 3 (Port 8003)                             │
│         │                                                     │
│         └─> Session Storage via HAProxy (Port 3309)         │
└─────────────────────────────────────────────────────────────┘
                          │
┌─────────────────────────────────────────────────────────────┐
│                    Database Layer                            │
├─────────────────────────────────────────────────────────────┤
│  HAProxy (Port 3309)                                         │
│    ├─> MySQL DB1 (Port 3307) ←──┐                          │
│    │                              │                          │
│    └─> MySQL DB2 (Port 3308) ────┘                          │
│         (Master-Master Replication)                          │
│                                                               │
│  Database Test Web UI (Port 9090)                           │
└─────────────────────────────────────────────────────────────┘
```

## Project Structure

```
.
├── db/                         # Database cluster component
│   ├── docker-compose.yml      # Database services configuration
│   ├── configuration.conf      # HAProxy config for MySQL load balancing
│   ├── docker-commands.sh      # Script to set up master-master replication
│   ├── db_config/
│   │   └── mysql-config.conf   # MySQL replication configuration
│   └── webservice/             # Database testing web interface
│       ├── Dockerfile
│       ├── index.php           # Query submission form
│       ├── db.php              # Query execution and results display
│       └── include/
│           └── connect.php     # Database connection configuration
│
└── ws/                         # Web service cluster component
    ├── docker-compose.yml      # Web server services configuration
    ├── configuration.conf      # HAProxy config for web server load balancing
    ├── haproxy.sh              # Script to start HAProxy
    ├── Dockerfile              # PHP Apache image with mysqli
    ├── code.php                # Session handler implementation
    ├── serv1/
    │   └── index.php           # Server 1 application
    ├── serv2/
    │   └── index.php           # Server 2 application
    └── serv3/
        └── index.php           # Server 3 application
```

## Components Description

### Database Cluster (`db/`)

#### MySQL Master-Master Replication
- **db1** and **db2**: Two MySQL 8.0 instances configured for bidirectional replication
- Changes made to either database automatically replicate to the other
- Ensures data consistency and high availability
- Each instance runs with a unique server ID

#### HAProxy Load Balancer
- Distributes MySQL connections across both database instances
- Uses round-robin algorithm
- Listens on port 3309
- Backend servers: db1 (3307) and db2 (3308)

#### Database Test Web Interface
- Web-based tool to test database queries
- Accessible on port 9090
- Features:
  - Select database server (db1 or db2)
  - Enter database name
  - Execute custom SQL queries
  - View results in formatted HTML tables

#### Configuration Details
- **mysql-config.conf**: Enables binary logging and configures auto-increment settings to prevent ID collisions
- **docker-commands.sh**: Automates the setup of master-master replication
  - Creates replication users
  - Grants necessary privileges
  - Configures both databases as masters and slaves to each other

### Web Service Cluster (`ws/`)

#### Load-Balanced Web Servers
- **php1, php2, php3**: Three identical PHP 8.0 Apache servers
- Each server runs on a separate port (8001, 8002, 8003)
- Share the same application code through Docker volumes

#### HAProxy Load Balancer
- Distributes HTTP requests across the three web servers
- Uses round-robin algorithm
- Listens on port 8000
- Ensures even distribution of traffic

#### Session Management
- Custom session handler (`SessionHandlerCustom` in `code.php`)
- Stores PHP sessions in the MySQL database cluster
- Connects to MySQL through HAProxy (port 3309)
- Provides session persistence across all web servers
- Features:
  - Automatic session table creation
  - CRUD operations for session data
  - Timestamp tracking for session modifications

#### Application Features
- Simple web form to collect user names
- Demonstrates session persistence across multiple servers
- Sessions stored in the replicated MySQL database
- Accessible through HAProxy at http://localhost:8000

## Setup Instructions

### Prerequisites
- Docker and Docker Compose installed
- HAProxy installed on the host system
- Ports available: 3307, 3308, 3309, 8000, 8001, 8002, 8003, 9090

### Starting the Database Cluster

1. Navigate to the database directory:
   ```bash
   cd db/
   ```

2. Start the database services:
   ```bash
   docker-compose up -d
   ```

3. Wait for the databases to initialize (approximately 30 seconds)

4. Run the replication setup script:
   ```bash
   chmod +x docker-commands.sh
   ./docker-commands.sh
   ```

5. Start the HAProxy load balancer:
   ```bash
   sudo haproxy -f configuration.conf
   ```

6. Verify replication status:
   ```bash
   docker exec db1 mysql -uroot -proot -e "SHOW SLAVE STATUS\G" | grep -E "Slave_IO_Running|Slave_SQL_Running"
   docker exec db2 mysql -uroot -proot -e "SHOW SLAVE STATUS\G" | grep -E "Slave_IO_Running|Slave_SQL_Running"
   ```
   Both should show `Yes` for `Slave_IO_Running` and `Slave_SQL_Running`

### Starting the Web Service Cluster

1. Navigate to the web service directory:
   ```bash
   cd ws/
   ```

2. Start the web server services:
   ```bash
   docker-compose up -d
   ```

3. Start the HAProxy load balancer:
   ```bash
   chmod +x haproxy.sh
   ./haproxy.sh
   ```

### Accessing the Applications

- **Web Application**: http://localhost:8000
- **Database Test Interface**: http://localhost:9090
- **Individual Web Servers**:
  - Server 1: http://localhost:8001
  - Server 2: http://localhost:8002
  - Server 3: http://localhost:8003
- **Direct Database Access**:
  - DB1: localhost:3307
  - DB2: localhost:3308

## Usage Examples

### Testing Web Service Load Balancing

1. Open http://localhost:8000 in your browser
2. Enter your name and submit the form
3. Refresh the page multiple times
4. The session persists across requests even though different servers may handle each request

### Testing Database Replication

1. Open http://localhost:9090
2. Select "Server 1" and enter:
   - Database: `sessions`
   - Query: `CREATE TABLE test (id INT PRIMARY KEY, name VARCHAR(50))`
3. Click "Send"
4. Switch to "Server 2" and query:
   - Query: `SHOW TABLES`
5. The `test` table should appear, confirming replication works

### Testing Database Load Balancing

Connect to the HAProxy endpoint and execute queries:
```bash
mysql -h 127.0.0.1 -P 3309 -u root -proot -e "SELECT @@hostname;"
```
Run this multiple times to see connections distributed between db1 and db2.

## Technical Details

### Session Handler Implementation
- Implements PHP's `SessionHandlerInterface`
- Methods:
  - `open()`: Creates the sessions table if it doesn't exist
  - `read()`: Retrieves session data by session ID
  - `write()`: Inserts or updates session data
  - `destroy()`: Deletes session data
  - `close()`: Returns true (no cleanup needed)
  - `gc()`: Garbage collection (returns 1)

### MySQL Replication Configuration
- Binary logging enabled on both databases
- Auto-increment increment: 2 (prevents ID conflicts)
- Auto-increment offset: 1
- Replication user: `replica_user` with password `itsasecret`

### Load Balancing Strategy
- **Algorithm**: Round-robin
- **Web Servers**: Max 100 connections per server
- **Database Servers**: Max 1024 connections per server
- **Timeouts**: 5s connect, 50s client/server

## Troubleshooting

### Replication Issues
Check slave status:
```bash
docker exec db1 mysql -uroot -proot -e "SHOW SLAVE STATUS\G"
docker exec db2 mysql -uroot -proot -e "SHOW SLAVE STATUS\G"
```

### Connection Issues
Verify containers are running:
```bash
docker ps
```

Check HAProxy is running:
```bash
ps aux | grep haproxy
```

### Session Issues
Verify the sessions table exists:
```bash
mysql -h 127.0.0.1 -P 3309 -u root -proot sessions -e "SHOW TABLES;"
```

## Security Considerations

⚠️ **Warning**: This setup is for development/demonstration purposes only!

- Default MySQL root password is `root` (insecure)
- Replication password is hardcoded (insecure)
- No SSL/TLS encryption for database connections
- Web servers run with default configurations
- For production use, implement:
  - Strong passwords
  - SSL/TLS encryption
  - Proper firewall rules
  - Security hardening for all services

## Technologies Used

- **Docker & Docker Compose**: Container orchestration
- **MySQL 8.0**: Relational database with replication
- **PHP 8.0**: Server-side scripting
- **Apache**: Web server
- **HAProxy**: Load balancer
- **Bootstrap 5.2.3**: Frontend styling

## License

This project is for educational purposes.
