/* COMMANDS IN ORDER
docker run --name some-mysql -e MYSQL_ROOT_PASSWORD=my-secret-pw -d mysql
docker ps
docker exec -it iot bash
mysql -p
hamza
CREATE DATABASE iot
USE iot

 */

--1 locations;

CREATE TABLE locations (
    id INT AUTO_INCREMeNT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    address VARCHAR(100),
    description VARCHAR(200));

+-------------+--------------+------+-----+---------+----------------+
| Field       | Type         | Null | Key | Default | Extra          |
+-------------+--------------+------+-----+---------+----------------+
| id          | int          | NO   | PRI | NULL    | auto_increment |
| name        | varchar(50)  | NO   |     | NULL    |                |
| address     | varchar(100) | YES  |     | NULL    |                |
| description | varchar(200) | YES  |     | NULL    |                |
+-------------+--------------+------+-----+---------+----------------+
INSERT INTO locations (name, address, description) VALUES
    ('class1','youcode 1st floor','this location should have at least 3 devices');


INSERT INTO locations (name, address, description) VALUES
    ('class2','1st floor','this location should have at least 3 devices'),
    ('class3','youcode 1st floor','this location should have at least 3 devices');

SELECT * FROM locations;
+----+--------+-------------------+----------------------------------------------+
| id | name   | address           | description                                  |
+----+--------+-------------------+----------------------------------------------+
|  1 | class1 | youcode 1st floor | this location should have at least 3 devices |
|  2 | class2 | 1st floor         | this location should have at least 3 devices |
|  3 | class3 | youcode 1st floor | this location should have at least 3 devices |
+----+--------+-------------------+----------------------------------------------+

UPDATE locations SET address = 'youcode 1st floor'
    WHERE id = 2;
    Rows matched: 1  Changed: 1  Warnings: 0

SELECT * FROM locations;
+----+--------+-------------------+----------------------------------------------+
| id | name   | address           | description                                  |
+----+--------+-------------------+----------------------------------------------+
|  1 | class1 | youcode 1st floor | this location should have at least 3 devices |
|  2 | class2 | youcode 1st floor | this location should have at least 3 devices |
|  3 | class3 | youcode 1st floor | this location should have at least 3 devices |
+----+--------+-------------------+----------------------------------------------+


INSERT INTO locations (name, address, description) VALUES
    ('class4','youcode 2nd floor','this location should have at least 3 devices'),
    ('class5','youcode 2nd floor','this location should have at least 3 devices');

ALTER TABLE locations MODIFY COLUMN description VARCHAR(150) NOT NULL DEFAULT 'this location should have at least 3 devices';
+-------------+--------------+------+-----+----------------------------------------------+----------------+
| Field       | Type         | Null | Key | Default                                      | Extra          |
+-------------+--------------+------+-----+----------------------------------------------+----------------+
| id          | int          | NO   | PRI | NULL                                         | auto_increment |
| name        | varchar(50)  | NO   |     | NULL                                         |                |
| address     | varchar(100) | YES  |     | NULL                                         |                |
| description | varchar(150) | NO   |     | this location should have at least 3 devices |                |
+-------------+--------------+------+-----+----------------------------------------------+----------------+



--2 devices;

CREATE TABLE devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    serial_number CHAR(6) UNIQUE NOT NULL CHECK (CHAR_LENGTH(serial_number) = 6),
    status VARCHAR(60) DEFAULT 'offline' CHECK (status IN ('online', 'offline', 'under maintenance')),
    location_id INT NOT NULL, FOREIGN KEY (location_id) REFERENCES locations(id));
    --then add NOT NULL status with:
    ALTER TABLE devices MODIFY COLUMN status VARCHAR(60) NOT NULL DEFAULT 'offline' CHECK (status IN ('online', 'offline', 'under maintenance'))
+---------------+-------------+------+-----+---------+----------------+
| Field         | Type        | Null | Key | Default | Extra          |
+---------------+-------------+------+-----+---------+----------------+
| id            | int         | NO   | PRI | NULL    | auto_increment |
| name          | varchar(50) | NO   |     | NULL    |                |
| serial_number | char(6)     | NO   | UNI | NULL    |                |
| status        | varchar(60) | NO   |     | offline |                |
| location_id   | int         | NO   | MUL | NULL    |                |
+---------------+-------------+------+-----+---------+----------------+






