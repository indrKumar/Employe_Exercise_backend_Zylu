# Employee Management Backend API

I built this as a simple REST API for managing employees — Core PHP and MySQL, no framework, no dependencies. It does the standard CRUD stuff, and it also handles the business rule from the assignment: flag any employee who's active and has been with the company for 5+ years. I baked that logic straight into the SQL query so the API just hands back a ready-to-use `highlight_green` field.

## Stack I used

- Core PHP (8.0+)
- MySQL
- Apache via XAMPP (should work the same on WAMP/LAMP)
- JSON responses
- API version: v1

## How to set up the database

1. Start Apache and MySQL from your XAMPP control panel.
2. Open phpMyAdmin.
3. Import `employee_db.sql`. This creates the `employee_db` database, the `employees` table, and a few sample records so there's data to test with right away.

(If you already have an `employee_db` from a previous attempt, drop it first — Operations tab → Drop the database — otherwise the import throws a "database already exists" error on the first line and you might miss the table not actually being created.)

## How to run the backend

1. Drop the project folder into your web root. On XAMPP:

   ```
   xampp/htdocs/employee_app_backend
   ```

2. Check `config/database.php` matches your local MySQL setup. I left it at the XAMPP defaults:

   ```php
   private $host = "localhost";
   private $dbname = "employee_db";
   private $username = "root";
   private $password = "";
   ```

3. Make sure Apache and MySQL are both running.

No build step, no Composer — just hit the base URL and you should get JSON back.

## Base URL

```
http://localhost/employee_app_backend/api/v1/employees.php
```

Everything routes through this one file, and an `action` query param tells it what to do.

## Endpoints

| Method | Action | URL |
|--------|--------|-----|
| GET | List all employees | `employees.php?action=getAllEmployees` |
| GET | Get one employee | `employees.php?action=getEmployee&id=1` |
| POST | Create an employee | `employees.php?action=createEmployee` |
| PUT | Update an employee | `employees.php?action=updateEmployee&id=1` |
| DELETE | Delete an employee | `employees.php?action=deleteEmployee&id=1` |

### Get all employees

```
GET /api/v1/employees.php?action=getAllEmployees
```

Returns everyone, sorted by first name, each one already carrying `highlight_green`.

### Get a single employee

```
GET /api/v1/employees.php?action=getEmployee&id=1
```

### Create an employee

```
POST /api/v1/employees.php?action=createEmployee
```

Body:

```json
{
    "employee_code": "EMP006",
    "first_name": "Rohit",
    "last_name": "Sharma",
    "email": "rohit@test.com",
    "department": "IT",
    "designation": "Backend Developer",
    "joining_date": "2019-06-15",
    "status": "Active"
}
```

### Update an employee

```
PUT /api/v1/employees.php?action=updateEmployee&id=1
```

Same shape as create, just targeting the ID in the URL:

```json
{
    "employee_code": "EMP006",
    "first_name": "Rohit",
    "last_name": "Sharma",
    "email": "rohit_updated@test.com",
    "department": "IT",
    "designation": "Senior Backend Developer",
    "joining_date": "2019-06-15",
    "status": "Active"
}
```

### Delete an employee

```
DELETE /api/v1/employees.php?action=deleteEmployee&id=1
```

## The business rule

This is the main point of the exercise, so here's exactly how I did it. Every response includes `highlight_green`, computed in the SQL itself (not in PHP) using `TIMESTAMPDIFF`. It comes back as `1` when:

- `status` is `Active`, **and**
- they've been with the company 5+ years, based on `joining_date`

Otherwise it's `0`. I did it this way so the frontend doesn't have to touch any date math at all — it just reads the flag and colors the row.

## Sample response

```json
{
    "status": true,
    "message": "Employee List",
    "data": [
        {
            "id": 1,
            "employee_code": "EMP001",
            "first_name": "Rahul",
            "last_name": "Sharma",
            "email": "rahul@test.com",
            "department": "IT",
            "designation": "Software Engineer",
            "joining_date": "2018-02-15",
            "status": "Active",
            "highlight_green": 1
        }
    ]
}
```

## Status codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 400 | Bad request |
| 404 | Not found |
| 405 | Method not allowed |
| 500 | Server error |

## How I tested it

Postman mostly, plus curl for quick checks. Also tested it end-to-end against the Flutter app using the `http` package.

## Author

Built by me — Core PHP + MySQL backend for the employee directory exercise.
# Employe_Exercise_backend_Zylu
