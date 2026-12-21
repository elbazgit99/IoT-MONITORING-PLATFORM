INSERT INTO locations (id, name, address, description) VALUES
(1, 'YouCode Yousoufia', 'campus Youssoufia, hay mohammadi', 'breaking code room'),
(2, 'YouCode Safi',      'campus Safi, hay zerktouni', 'playground'),
(3, 'YouCode Nador',     'campus Nador, taouima', 'green zone');


-- Yousoufia: 4 devices, Safi: 2, Nador: none
INSERT INTO devices (serial_number, name, status, location_id) VALUES
('SN-00001', 'Weather station', 'online',            1),
('SN-00002', 'Thermostat',      'online',            1),
('SN-00003', 'Air monitor',     'under maintenance', 1),
('SN-00004', 'Power meter',     'online',            1),
('SN-00005', 'Cooler',          'online',            2),
('SN-00006', 'Router',          'offline',           2);
INSERT INTO devices (serial_number,name,status,location_id) VALUES ('SN-00007','Weather station','online',3);

-- SN-00006 has no sensors
INSERT INTO sensors (id, name, type, unit, device_serial) VALUES
(1, 'Outdoor temperature', 'temperature', '°C',  'SN-00001'),
(2, 'Outdoor humidity',    'humidity',    '%',   'SN-00001'),
(3, 'Room temperature',    'temperature', '°C',  'SN-00002'),
(4, 'Office CO2',          'CO2',         'ppm', 'SN-00003'),
(5, 'Power usage',         'power',       'kW',  'SN-00004'),
(6, 'Cold temperature',    'temperature', '°C',  'SN-00005'),
(7, 'Cold humidity',       'humidity',    '%',   'SN-00005');



-- Sensor 7 has no measurements.
-- For sensor 3, the latest date does not have the highest id.
--date is dafaulted to CURRENT_TIMESTAMP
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


-- Group 3 is empty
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



