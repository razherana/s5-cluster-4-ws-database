#!/usr/bin/sh

# Create user and grant privilege on db1
docker exec db1 mysql -uroot -proot -e "CREATE USER IF NOT EXISTS 'replica_user'@'%' IDENTIFIED BY 'itsasecret';"
docker exec db1 mysql -uroot -proot -e "GRANT REPLICATION SLAVE ON *.* TO 'replica_user'@'%';"
docker exec db1 mysql -uroot -proot -e "FLUSH PRIVILEGES;"

# Create user and grant privilege on db2
docker exec db2 mysql -uroot -proot -e "CREATE USER IF NOT EXISTS 'replica_user'@'%' IDENTIFIED BY 'itsasecret';"
docker exec db2 mysql -uroot -proot -e "GRANT REPLICATION SLAVE ON *.* TO 'replica_user'@'%';"
docker exec db2 mysql -uroot -proot -e "FLUSH PRIVILEGES;"

# Configure authentication for both servers
docker exec db1 mysql -uroot -proot -e "
ALTER USER 'replica_user'@'%' 
IDENTIFIED WITH mysql_native_password 
BY 'itsasecret';
FLUSH PRIVILEGES;
"

docker exec db2 mysql -uroot -proot -e "
ALTER USER 'replica_user'@'%' 
IDENTIFIED WITH mysql_native_password 
BY 'itsasecret';
FLUSH PRIVILEGES;
"

# Get master status from db1 and configure db2 as slave to db1
echo "Getting master status from db1..."
DB1_STATUS=$(docker exec db1 mysql -uroot -proot -e "SHOW MASTER STATUS;" 2>/dev/null | tail -1)
DB1_FILE=$(echo "$DB1_STATUS" | awk '{print $1}')
DB1_POS=$(echo "$DB1_STATUS" | awk '{print $2}')

echo "db1 File: $DB1_FILE, Position: $DB1_POS"

# Configure db2 as slave to db1
docker exec db2 mysql -uroot -proot -e "
STOP SLAVE;
CHANGE MASTER TO
  MASTER_HOST='db1', 
  MASTER_USER='replica_user',
  MASTER_PASSWORD='itsasecret',
  MASTER_LOG_FILE='$DB1_FILE', 
  MASTER_LOG_POS=$DB1_POS;
START SLAVE;
"

echo "db2 configured as slave to db1"

# Get master status from db2 and configure db1 as slave to db2
echo "Getting master status from db2..."
DB2_STATUS=$(docker exec db2 mysql -uroot -proot -e "SHOW MASTER STATUS;" 2>/dev/null | tail -1)
DB2_FILE=$(echo "$DB2_STATUS" | awk '{print $1}')
DB2_POS=$(echo "$DB2_STATUS" | awk '{print $2}')

echo "db2 File: $DB2_FILE, Position: $DB2_POS"

# Configure db1 as slave to db2
docker exec db1 mysql -uroot -proot -e "
STOP SLAVE;
CHANGE MASTER TO
  MASTER_HOST='db2', 
  MASTER_USER='replica_user',
  MASTER_PASSWORD='itsasecret',
  MASTER_LOG_FILE='$DB2_FILE', 
  MASTER_LOG_POS=$DB2_POS;
START SLAVE;
"

echo "db1 configured as slave to db2"

# Verify replication status
echo "Checking replication status on db1:"
docker exec db1 mysql -uroot -proot -e "SHOW SLAVE STATUS\G" | grep -E "Slave_IO_Running|Slave_SQL_Running"

echo "Checking replication status on db2:"
docker exec db2 mysql -uroot -proot -e "SHOW SLAVE STATUS\G" | grep -E "Slave_IO_Running|Slave_SQL_Running"