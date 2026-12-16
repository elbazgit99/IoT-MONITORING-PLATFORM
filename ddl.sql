--locations
CREATE TABLE locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  address VARCHAR(100) NOT NULL,
  description VARCHAR(150) NOT NULL
);

+-------------+--------------+------+-----+---------+----------------+
| Field       | Type         | Null | Key | Default | Extra          |
+-------------+--------------+------+-----+---------+----------------+
| id          | int          | NO   | PRI | NULL    | auto_increment |
| name        | varchar(50)  | NO   |     | NULL    |                |
| address     | varchar(100) | NO   |     | NULL    |                |
| description | varchar(150) | NO   |     | NULL    |                |
+-------------+--------------+------+-----+---------+----------------+

--devices
CREATE TABLE devices (
  serial_number CHAR(8) NOT NULL UNIQUE CHECK (CHAR_LENGTH(serial_number) = 8),
  name VARCHAR(50) NOT NULL,
  status VARCHAR(60) NOT NULL DEFAULT 'offline' CHECK(
    status IN ('online', 'offline', 'under maintenance')
  ),
  location_id INT NOT NULL,
  FOREIGN KEY (location_id) REFERENCES locations(id)
);
Query OK,
0 rows affected (0.077 sec)
+---------------+-------------+------+-----+---------+-------+
| Field         | Type        | Null | Key | Default | Extra |
+---------------+-------------+------+-----+---------+-------+
| serial_number | char(8)     | NO   | PRI | NULL    |       |
| name          | varchar(50) | NO   |     | NULL    |       |
| status        | varchar(60) | NO   |     | offline |       |
| location_id   | int         | NO   | MUL | NULL    |       |
+---------------+-------------+------+-----+---------+-------+

--sensors
CREATE TABLE sensors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  type VARCHAR(30) NOT NULL,
  unit VARCHAR(20) NOT NULL,
  device_serial CHAR(8) NOT NULL,
  FOREIGN KEY (device_serial) REFERENCES devices(serial_number)
);
Query OK,
0 rows affected (0.033 sec)
+---------------+-------------+------+-----+---------+----------------+
| Field         | Type        | Null | Key | Default | Extra          |
+---------------+-------------+------+-----+---------+----------------+
| id            | int         | NO   | PRI | NULL    | auto_increment |
| name          | varchar(50) | NO   |     | NULL    |                |
| type          | varchar(30) | NO   |     | NULL    |                |
| unit          | varchar(20) | NO   |     | NULL    |                |
| device_serial | char(8)     | NO   | MUL | NULL    |                |
+---------------+-------------+------+-----+---------+----------------+

--measurements
CREATE TABLE measurements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  value DECIMAL(5, 1) NOT NULL,
  date DATETIME DEFAULT CURRENT_TIMESTAMP,
  sensor_id INT NOT NULL,
  FORE IGN KEY (sensor_id) REFERENCES sensors(id)
);
Query OK,
0 rows affected (0.059 sec)

+-----------+--------------+------+-----+-------------------+-------------------+
| Field     | Type         | Null | Key | Default           | Extra             |
+-----------+--------------+------+-----+-------------------+-------------------+
| id        | int          | NO   | PRI | NULL              | auto_increment    |
| value     | decimal(5,1) | NO   |     | NULL              |                   |
| date      | datetime     | YES  |     | CURRENT_TIMESTAMP | DEFAULT_GENERATED |
| sensor_id | int          | NO   | MUL | NULL              |                   |
+-----------+--------------+------+-----+-------------------+-------------------+
4 rows in set (0.010 sec)

--theGroups
CREATE TABLE theGroups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  description VARCHAR(100) NOT NULL
);


+-------------+--------------+------+-----+---------+----------------+
| Field       | Type         | Null | Key | Default | Extra          |
+-------------+--------------+------+-----+---------+----------------+
| id          | int          | NO   | PRI | NULL    | auto_increment |
| name        | varchar(50)  | NO   |     | NULL    |                |
| description | varchar(100) | NO   |     | NULL    |                |
+-------------+--------------+------+-----+---------+----------------+

--deviceGrups
CREATE TABLE deviceGrups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  device_serial CHAR(8) NOT NULL,
  group_id INT NOT NULL,
  FOREIGN KEY (device_serial) REFERENCES devices(serial_number),
  FOREIGN KEY (group_id) REFERENCES theGroups(id)
);


+---------------+---------+------+-----+---------+----------------+
| Field         | Type    | Null | Key | Default | Extra          |
+---------------+---------+------+-----+---------+----------------+
| id            | int     | NO   | PRI | NULL    | auto_increment |
| device_serial | char(8) | NO   | MUL | NULL    |                |
| group_id      | int     | NO   | MUL | NULL    |                |
+---------------+---------+------+-----+---------+----------------+


