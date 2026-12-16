SET NAMES utf8mb4;
USE iot;
--DELETE FROM deviceGrups;
-- Run once, on empty tables.
START TRANSACTION;

INSERT INTO locations (id, name, address, description) VALUES
(1, 'YouCode Yousoufia', 'campus Youssoufia, hay mohammadi', 'breaking code room'),
(2, 'YouCode Safi',      'campus Safi, hay zerktouni', 'playground'),
(3, 'YouCode Nador',     'campus Nador, taouima', 'green zone');

+----+-------------------+----------------------------------+--------------------+
| id | name              | address                          | description        |
+----+-------------------+----------------------------------+--------------------+
|  1 | YouCode Yousoufia | campus Youssoufia, hay mohammadi | breaking code room |
|  2 | YouCode Safi      | campus Safi, hay zerktouni       | playground         |
|  3 | YouCode Nador     | campus Nador, taouima            | green zone         |
+----+-------------------+----------------------------------+--------------------+


-- Yousoufia: 4 devices, Safi: 2, Nador: none
INSERT INTO devices (serial_number, name, status, location_id) VALUES
('SN-00001', 'Weather station', 'online',            1),
('SN-00002', 'Thermostat',      'online',            1),
('SN-00003', 'Air monitor',     'under maintenance', 1),
('SN-00004', 'Power meter',     'online',            1),
('SN-00005', 'Cooler',          'online',            2),
('SN-00006', 'Router',          'offline',           2);
INSERT INTO devices (serial_number,name,status,location_id) VALUES ('SN-00007','Weather station','online',3);

+---------------+-----------------+-------------------+-------------+
| serial_number | name            | status            | location_id |
+---------------+-----------------+-------------------+-------------+
| SN-00001      | Weather station | online            |           1 |
| SN-00002      | Thermostat      | online            |           1 |
| SN-00003      | Air monitor     | under maintenance |           1 |
| SN-00004      | Power meter     | online            |           1 |
| SN-00005      | Cooler          | online            |           2 |
| SN-00006      | Router          | offline           |           2 |
| SN-00007      | Weather station | online            |           3 |
+---------------+-----------------+-------------------+-------------+

-- SN-00006 has no sensors
INSERT INTO sensors (id, name, type, unit, device_serial) VALUES
(1, 'Outdoor temperature', 'temperature', '°C',  'SN-00001'),
(2, 'Outdoor humidity',    'humidity',    '%',   'SN-00001'),
(3, 'Room temperature',    'temperature', '°C',  'SN-00002'),
(4, 'Office CO2',          'CO2',         'ppm', 'SN-00003'),
(5, 'Power usage',         'power',       'kW',  'SN-00004'),
(6, 'Cold temperature',    'temperature', '°C',  'SN-00005'),
(7, 'Cold humidity',       'humidity',    '%',   'SN-00005');

+----+---------------------+-------------+------+---------------+
| id | name                | type        | unit | device_serial |
+----+---------------------+-------------+------+---------------+
|  1 | Outdoor temperature | temperature | C    | SN-00001      |
|  2 | Outdoor humidity    | humidity    | %    | SN-00001      |
|  3 | Room temperature    | temperature | C    | SN-00002      |
|  4 | Office CO2          | CO2         | ppm  | SN-00003      |
|  5 | Power usage         | power       | kW   | SN-00004      |
|  6 | Cold temperature    | temperature | C    | SN-00005      |
|  7 | Cold humidity       | humidity    | %    | SN-00005      |
+----+---------------------+-------------+------+---------------+


-- Sensor 7 has no measurements.
-- For sensor 3, the latest date does not have the highest id.
--date is dafaulted to CURRENT_TIMESTAMP
INSERT INTO measurements (id, value, sensor_id) VALUES
(1,  14.5, 1),
(2,  18.0, 1),
(3,  72.0, 2),
(4,  60.0,  2),
(5,  23.5,  3),
(6,  20.0,  3),
(7,  450.0, 4),
(8,  820.0, 4),
(9,  12.5,  5),
(10, 18.0,  5),
(11, -18.0, 6),
(12, -15.5, 6);

+----+-------+---------------------+-----------+
| id | value | date                | sensor_id |
+----+-------+---------------------+-----------+
|  1 |  14.5 | 2026-12-16 14:49:12 |         1 |
|  2 |  18.0 | 2026-12-16 14:50:14 |         1 |
|  3 |  72.0 | 2026-12-16 14:50:14 |         2 |
|  4 |  60.0 | 2026-12-16 14:50:48 |         2 |
|  5 |  23.5 | 2026-12-16 14:50:48 |         3 |
|  6 |  20.0 | 2026-12-16 14:50:48 |         3 |
|  7 | 450.0 | 2026-12-16 14:53:10 |         4 |
|  8 | 820.0 | 2026-12-16 14:53:10 |         4 |
|  9 |  12.5 | 2026-12-16 14:53:10 |         5 |
| 10 |  18.0 | 2026-12-16 14:53:28 |         5 |
| 11 | -18.0 | 2026-12-16 14:53:28 |         6 |
| 12 | -15.5 | 2026-12-16 14:53:28 |         6 |
+----+-------+---------------------+-----------+


-- Group 3 is empty
INSERT INTO theGroups (id, name, description) VALUES
(1, 'Climate',  'Temperature and air quality'),
(2, 'Critical', 'Devices to monitor first'),
(3, 'Pilot',    'Reserved for future tests');

+----+----------+-----------------------------+
| id | name     | description                 |
+----+----------+-----------------------------+
|  1 | Climate  | Temperature and air quality |
|  2 | Critical | Devices to monitor first    |
|  3 | Pilot    | Reserved for future tests   |
+----+----------+-----------------------------+

INSERT INTO deviceGrups (id, device_serial, group_id) VALUES
(1, 'SN-00001', 1),
(2, 'SN-00002', 1),
(3, 'SN-00003', 1),
(4, 'SN-00005', 1),
(5, 'SN-00004', 2),
(6, 'SN-00005', 2);

+----+---------------+----------+
| id | device_serial | group_id |
+----+---------------+----------+
|  1 | SN-00001      |        1 |
|  2 | SN-00002      |        1 |
|  3 | SN-00003      |        1 |
|  4 | SN-00005      |        1 |
|  5 | SN-00004      |        2 |
|  6 | SN-00005      |        2 |
+----+---------------+----------+
