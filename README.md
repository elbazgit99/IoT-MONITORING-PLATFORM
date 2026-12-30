****
# IoT Monitoring Platform

A web application that allows administrators to manage IoT devices through a simple interface without writing SQL queries.

Built with **procedural PHP**, **MySQLi**, **MySQL**, **Nginx**, and **Docker Compose**.

## Features

- **Dashboard:** Total devices and counts by status.
- **Read:** Display devices, search by name, and filter by status.
- **Create:** Register new devices.
- **Update:** Edit existing device information.
- **Delete:** Remove devices after confirmation.

## Tech Stack

- PHP (Procedural) and MySQLi
- MySQL
- Nginx and PHP-FPM
- Docker Compose
- HTML and Tailwind CSS

## Project Structure

```text
project/
├── docker-compose.yml
├── README.md
├── docker/
│   ├── nginx/default.conf
│   └── php/Dockerfile
├── database/
│   └── init.sql
└── src/
    ├── index.php
    ├── config/database.php
    ├── includes/
    │   ├── header.php
    │   └── footer.php
    └── devices/
        ├── read.php
        ├── create.php
        ├── update.php
        └── delete.php
```

## Getting Started

**Requirements:** Docker Desktop or Docker Engine with Docker Compose.

1. Clone the repository:

```bash
git clone  https://github.com/elbazgit99/IoT-MONITORING-PLATFORM.git
```

2. Build and start the containers:

```bash
docker compose up -d --build
```

3. Open the application:

```text
http://localhost:8080
```

### Useful Commands

```bash
docker compose ps
docker compose logs
docker compose down
```

## Validation & Security

- All device fields are required.
- Serial numbers must be unique.
- Status must be `online`, `offline`, or `under maintenance`.
- Selected locations must exist.
- Use prepared statements for user-provided SQL values.
- Validate data on the server.
- Escape displayed output using `htmlspecialchars()`.
- Use POST for deletion.
- Redirect after successful operations using `header()`.

## Development Plan

| Day | Tasks |
|---|---|
| 1 | Docker setup and database connection |
| 2 | File organization and device listing |
| 3 | Create form and validation |
| 4 | Update and delete operations |
| 5 | Dashboard, filters, styling, and testing |


**Main objectives:** Docker configuration, complete CRUD, procedural MySQLi, prepared statements, server-side validation, reusable PHP files, and a coherent user interface.
****