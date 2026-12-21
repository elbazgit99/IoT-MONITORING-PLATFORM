--locations
CREATE TABLE locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  address VARCHAR(100) NOT NULL,
  description VARCHAR(150) NOT NULL
);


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

--sensors
CREATE TABLE sensors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  type VARCHAR(30) NOT NULL,
  unit VARCHAR(20) NOT NULL,
  device_serial CHAR(8) NOT NULL,
  FOREIGN KEY (device_serial) REFERENCES devices(serial_number)
);


--measurements
CREATE TABLE measurements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  value DECIMAL(5, 1) NOT NULL,
  date DATETIME DEFAULT CURRENT_TIMESTAMP,
  sensor_id INT NOT NULL,
  FOREIGN KEY (sensor_id) REFERENCES sensors(id)
);


--theGroups
CREATE TABLE theGroups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  description VARCHAR(100) NOT NULL
);


--deviceGrups
CREATE TABLE deviceGrups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  device_serial CHAR(8) NOT NULL,
  group_id INT NOT NULL,
  FOREIGN KEY (device_serial) REFERENCES devices(serial_number),
  FOREIGN KEY (group_id) REFERENCES theGroups(id)
);


