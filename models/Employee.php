<?php

class Employee
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get All Employees
    public function getAllEmployees()
    {
        $query = "SELECT
                    id,
                    employee_code,
                    first_name,
                    last_name,
                    email,
                    department,
                    designation,
                    joining_date,
                    status,
                    CASE
                        WHEN status='Active'
                        AND TIMESTAMPDIFF(YEAR, joining_date, CURDATE()) >= 5
                        THEN 1
                        ELSE 0
                    END AS highlight_green
                FROM employees
                ORDER BY first_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get Single Employee
    public function getEmployee($id)
    {
        $query = "SELECT
                    id,
                    employee_code,
                    first_name,
                    last_name,
                    email,
                    department,
                    designation,
                    joining_date,
                    status,
                    CASE
                        WHEN status='Active'
                        AND TIMESTAMPDIFF(YEAR, joining_date, CURDATE()) >= 5
                        THEN 1
                        ELSE 0
                    END AS highlight_green
                FROM employees
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create Employee
    public function createEmployee($data)
    {
        $query = "INSERT INTO employees
                (
                    employee_code,
                    first_name,
                    last_name,
                    email,
                    department,
                    designation,
                    joining_date,
                    status
                )
                VALUES
                (
                    :employee_code,
                    :first_name,
                    :last_name,
                    :email,
                    :department,
                    :designation,
                    :joining_date,
                    :status
                )";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':employee_code' => $data['employee_code'],
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':email' => $data['email'],
            ':department' => $data['department'],
            ':designation' => $data['designation'],
            ':joining_date' => $data['joining_date'],
            ':status' => $data['status']
        ]);
    }

    // Update Employee
    public function updateEmployee($id, $data)
    {
        $query = "UPDATE employees
                SET
                    employee_code = :employee_code,
                    first_name = :first_name,
                    last_name = :last_name,
                    email = :email,
                    department = :department,
                    designation = :designation,
                    joining_date = :joining_date,
                    status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':employee_code' => $data['employee_code'],
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':email' => $data['email'],
            ':department' => $data['department'],
            ':designation' => $data['designation'],
            ':joining_date' => $data['joining_date'],
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }

    // Delete Employee
    public function deleteEmployee($id)
    {
        $query = "DELETE FROM employees WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
