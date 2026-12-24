
-- 1. View all devices installed in a given location?

--A. select all devices installed in LOCATION = YouCode Nador:
SELECT devices.serial_number AS device_serial ,devices.name AS device_name, locations.name AS location_name FROM devices JOIN 
locations ON devices.location_id = locations.id WHERE locations.name = 'YouCode Nador';


--A. select all devices installed in LOCATION = YouCode Safi:
SELECT devices.serial_number AS device_serial, devices.name AS device_name, locations.name AS location_name FROM
devices JOIN locations ON locations.id = devices.location_id WHERE locations.name = 'YouCode Safi';


--A. select all devices installed in LOCATION = YouCode Yousoufia:
SELECT devices.serial_number AS device_serial,devices.name AS device_name, locations.name AS location_name FROM locations JOIN devices ON 
locations.id = devices.location_id WHERE locations.name = 'YouCode Yousoufia';

-- 2. View all sensors associated with specific equipment?

-- A. View all sensors associated with device = Weather station
SELECT sensors.name as sensor_name, sensors.unit as sensor_unit, devices.name as device_name FROM
sensors JOIN devices ON devices.serial_number = sensors.device_serial WHERE devices.name = 'Weather station';


-- B. View all sensors associated with device = hermostat
SELECT sensors.name as sensor_name, sensors.unit as sensor_unit, devices.name AS device_name FROM devices JOIN
sensors ON devices.serial_number = sensors.device_serial WHERE devices.name = 'hermostat';
Empty set (0.002 sec)

-- C. View all sensors associated with device = Thermostat 
SELECT sensors.name AS sensor_name, sensors.unit AS sensor_unit, devices.name AS device_name FROM devices JOIN
 sensors ON devices.serial_number = sensors.device_serial WHERE devices.name = 'Thermostat';


-- D. View all sensors associated with device = Power meter 
SELECT sensors.name AS sensor_name, sensors.unit AS sensor_unit, devices.name AS device_name FROM devices JOIN
 sensors ON devices.serial_number = sensors.device_serial WHERE devices.name = 'Power meter';

-- E. View all sensors associated with device = Cooler 
SELECT sensors.name AS sensor_name, sensors.unit AS sensor_unit, devices.name AS device_name FROM devices JOIN
 sensors ON devices.serial_number = sensors.device_serial WHERE devices.name = 'Cooler';

-- F. View all sensors associated with device =Router
SELECT sensors.name as sensor_name , sensors.unit AS sensor_unit, devices.name AS device_name FROM 
devices JOIN sensors ON devices.serial_number = sensors.device_serial WHERE devices.name = 'Router';

Empty set (0.001 sec)

-- 3. Show all devices belonging to a given group.?

-- A. Show all devices belonging group = 'Climate':
SELECT devices.name as DEVICE_NAME, theGroups.name AS GROUP_NAME, deviceGroups.id AS GROUP_ID FROM devices JOIN deviceGroups ON 
devices.serial_number = deviceGroups.device_serial JOIN theGroups ON theGroups.id = deviceGroups.group_id WHERE theGroups.name = 'Climate';


-- B. Show all devices belonging group = 'Critical '
SELECT devices.name AS device_name, theGroups.name AS group_name, deviceGroups.group_id as group_id FROM devices JOIN
deviceGroups ON devices.serial_number = deviceGroups.device_serial JOIN
theGroups ON theGroups.id = deviceGroups.group_id WHERE theGroups.name = 'Critical';

-- C. Show all device belonging group = 'Pilot '
SELECT devices.name AS device_name, theGroups.name AS group_name, deviceGroups.group_id as group_id FROM devices JOIN 
deviceGroups ON devices.serial_number = deviceGroups.device_serial JOIN
theGroups ON theGroups.id = deviceGroups.group_id WHERE theGroups.name = 'Pilot';

Empty set (0.004 sec)

-- 4. Identify device belonging to several groups.? subquery
SELECT devices.name AS DEVICE_NAME, theGroups.name AS GROUP_NAME , deviceGroups.id AS GROUP_ID FROM devices JOIN 
deviceGroups ON devices.serial_number = deviceGroups.device_serial JOIN theGroups ON theGroups.id = deviceGroups.group_id
WHERE deviceGroups.device_serial IN (
  SELECT deviceGroups.device_serial FROM deviceGroups GROUP BY deviceGroups.device_serial HAVING count(*) > 1
  );

-- 5. Calculate the average of the measurements recorded for each sensor.?
SELECT sensors.name AS SENSOR_NAME, AVG(measurements.value) as AVERAGE_MEASUREMENTS FROM sensors JOIN measurements ON
sensors.id = measurements.sensor_id GROUP BY sensors.id , sensors.name;


SELECT sensors.name AS SENSOR_NAME, AVG(measurements.value) as AVERAGE_MEASUREMENTS FROM sensors JOIN measurements ON sensors.id =
measurements.sensor_id GROUP BY sensors.id, sensors.name

-- 6. Identify the sensor that recorded the highest measurement value.? using subquery
select sensors.name as SENSOR_NAME , measurements.value as HIGHEST_VALUE FROM sensors JOIN measurements ON
sensors.id = measurements.sensor_id WHERE measurements.value = (SELECT MAX(value) FROM measurements);

-- 7. Count the number of devices installed in each location.?
select locations.name AS LOCATION_NAME, COUNT(devices.serial_number) as DEVICE_COUNT FROM locations JOIN  devices ON 
locations.id = devices.location_id GROUP BY locations.id, locations.name;


-- 8. Show the last measurement recorded by each sensor.
SELECT sensors.name AS SENSOR_NAME,  measurements.value AS LATEST_VALUE,   measurements.date AS DATE FROM measurements  JOIN
sensors ON sensors.id = measurements.sensor_id WHERE (measurements.sensor_id, measurements.date) IN (
SELECT sensor_id,   MAX(date)     FROM measurements
GROUP BY sensor_id 
);

-- 9. Identify the location containing the greatest number of devices.?

select location_id as id,locations.name,COUNT(location_id) AS DEVICES_COUNT FROM devices JOIN locations ON locati
ons.id = devices.location_id GROUP BY location_id LIMIT 1; 

-- 10. View the total number of measurements generated by each piece of device.?
--it means a device serial_number how many times it belongs to sensor_id

SELECT devices.serial_number,devices.name AS DEVICE_NAME, COUNT(sensor_id) as MEASUREMENTS_NUMBER FROM measurements JOIN 
sensors ON sensors.id = measurements.sensor_id JOIN devices ON devices.serial_number = sensors.device_serial GROUP BY sensor_id;
