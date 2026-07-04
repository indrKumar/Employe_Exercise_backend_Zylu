CREATE DATABASE employee_db;

USE employee_db;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    department VARCHAR(100),
    designation VARCHAR(100),
    joining_date DATE NOT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO employees
(employee_code, first_name, last_name, email, department, designation, joining_date, status)
VALUES
('EMP001','Rahul','Sharma','rahul@test.com','IT','Software Engineer','2018-02-15','Active'),
('EMP002','Neha','Verma','neha@test.com','HR','HR Executive','2022-06-10','Active'),
('EMP003','Amit','Singh','amit@test.com','Finance','Accountant','2015-01-20','Inactive'),
('EMP004','Priya','Gupta','priya@test.com','IT','QA Engineer','2017-08-11','Active'),
('EMP005','Karan','Mehta','karan@test.com','Sales','Sales Executive','2024-01-01','Active');