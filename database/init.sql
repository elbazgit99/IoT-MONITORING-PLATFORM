USE iot_platform;

CREATE TABLE locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  address VARCHAR(100) NOT NULL,
  description VARCHAR(150) NOT NULL
);
CREATE TABLE devices (
  serial_number CHAR(8) NOT NULL UNIQUE CHECK (CHAR_LENGTH(serial_number) = 8),
  name VARCHAR(50) NOT NULL,
  status VARCHAR(60) NOT NULL DEFAULT 'offline' CHECK(
    status IN ('online', 'offline', 'under maintenance')
  ),
  location_id INT NOT NULL,
  FOREIGN KEY (location_id) REFERENCES locations(id)
  ON DELETE CASCADE
);

CREATE TABLE sensors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  type VARCHAR(30) NOT NULL,
  unit VARCHAR(20) NOT NULL,
  device_serial CHAR(8) NOT NULL,
  FOREIGN KEY (device_serial) REFERENCES devices(serial_number)
);


CREATE TABLE measurements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  value DECIMAL(5, 1) NOT NULL,
  date DATETIME DEFAULT CURRENT_TIMESTAMP,
  sensor_id INT NOT NULL,
  FOREIGN KEY (sensor_id) REFERENCES sensors(id)
);


CREATE TABLE theGroups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  description VARCHAR(100) NOT NULL
);


CREATE TABLE deviceGrups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  device_serial CHAR(8) NOT NULL,
  group_id INT NOT NULL,
  FOREIGN KEY (device_serial) REFERENCES devices(serial_number),
  FOREIGN KEY (group_id) REFERENCES theGroups(id)
);


INSERT INTO locations (id, name, address, description) VALUES
(1, 'YouCode Yousoufia', 'campus Youssoufia, hay mohammadi', 'breaking code room'),
(2, 'YouCode Safi',      'campus Safi, hay zerktouni', 'playground'),
(3, 'YouCode Nador',     'campus Nador, taouima', 'green zone');


INSERT INTO devices (serial_number, name, status, location_id) VALUES
('SN-00001', 'Weather station', 'online',            1),
('SN-00002', 'Thermostat',      'online',            1),
('SN-00003', 'Air monitor',     'under maintenance', 1),
('SN-00004', 'Power meter',     'online',            1),
('SN-00005', 'Cooler',          'online',            2),
('SN-00006', 'Router',          'offline',           2);
INSERT INTO devices (serial_number,name,status,location_id) VALUES ('SN-00007','Weather station','online',3);

INSERT INTO sensors (id, name, type, unit, device_serial) VALUES
(1, 'Outdoor temperature', 'temperature', '°C',  'SN-00001'),
(2, 'Outdoor humidity',    'humidity',    '%',   'SN-00001'),
(3, 'Room temperature',    'temperature', '°C',  'SN-00002'),
(4, 'Office CO2',          'CO2',         'ppm', 'SN-00003'),
(5, 'Power usage',         'power',       'kW',  'SN-00004'),
(6, 'Cold temperature',    'temperature', '°C',  'SN-00005'),
(7, 'Cold humidity',       'humidity',    '%',   'SN-00005');



INSERT INTO measurements (value, sensor_id) VALUES
(14.5, 1), 
(18.0, 1),
(72.0, 2),
(60.0,  2),
(23.5,  3),
(20.0,  3),
(450.0, 4),
(820.0, 4),
(12.5,  5),
(18.0,  5),
(-18.0, 6),
(-15.5, 6);

INSERT INTO theGroups (id, name, description) VALUES
(1, 'Climate',  'Temperature and air quality'),
(2, 'Critical', 'Devices to monitor first'),
(3, 'Pilot',    'Reserved for future tests');


INSERT INTO deviceGrups (id, device_serial, group_id) VALUES
(1, 'SN-00001', 1),
(2, 'SN-00002', 1),
(3, 'SN-00003', 1),
(4, 'SN-00005', 1),
(5, 'SN-00004', 2),
(6, 'SN-00005', 2);



