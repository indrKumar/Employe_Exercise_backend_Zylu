<?php

header("Content-Type: application/json");

require_once "../../config/database.php";
require_once "../../models/Employee.php";
require_once "../../helpers/response.php";

$db = new Database();
$conn = $db->connect();

$employee = new Employee($conn);

$action = $_GET['action'] ?? '';

switch ($action) {

    // GET ALL EMPLOYEES
    case "getAllEmployees":

        if ($_SERVER['REQUEST_METHOD'] != "GET") {
            jsonResponse(false, "Invalid Request Method", null, 405);
        }

        $result = $employee->getAllEmployees();
        jsonResponse(true, "Employee List", $result);

        break;


    // GET SINGLE EMPLOYEE
    case "getEmployee":

        if ($_SERVER['REQUEST_METHOD'] != "GET") {
            jsonResponse(false, "Invalid Request Method", null, 405);
        }

        if (!isset($_GET['id'])) {
            jsonResponse(false, "Employee ID is required", null, 400);
        }

        $result = $employee->getEmployee($_GET['id']);
        jsonResponse(true, "Employee Details", $result);

        break;


    // CREATE EMPLOYEE
    case "createEmployee":

        if ($_SERVER['REQUEST_METHOD'] != "POST") {
            jsonResponse(false, "Invalid Request Method", null, 405);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $employee->createEmployee($data);

        jsonResponse(true, "Employee Created Successfully");

        break;


    // UPDATE EMPLOYEE
    case "updateEmployee":

        if ($_SERVER['REQUEST_METHOD'] != "PUT") {
            jsonResponse(false, "Invalid Request Method", null, 405);
        }

        if (!isset($_GET['id'])) {
            jsonResponse(false, "Employee ID is required", null, 400);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $employee->updateEmployee($_GET['id'], $data);

        jsonResponse(true, "Employee Updated Successfully");

        break;


    // DELETE EMPLOYEE
    case "deleteEmployee":

        if ($_SERVER['REQUEST_METHOD'] != "DELETE") {
            jsonResponse(false, "Invalid Request Method", null, 405);
        }

        if (!isset($_GET['id'])) {
            jsonResponse(false, "Employee ID is required", null, 400);
        }

        $employee->deleteEmployee($_GET['id']);

        jsonResponse(true, "Employee Deleted Successfully");

        break;


    default:
        jsonResponse(false, "Invalid API Action", null, 404);
}
