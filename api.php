<?php
include_once "config.php";
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

function respond($data){ echo json_encode($data); exit; }

switch($action) {

  // === Employees ===
  case 'createEmployee':
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $dept = $_POST['department_id'] ?: null;
    $pos = $_POST['position'] ?? null;
    $stmt = $conn->prepare("INSERT INTO employees (name,email,department_id,position) VALUES (?,?,?,?)");
    $stmt->bind_param("ssis", $name, $email, $dept, $pos);
    if ($stmt->execute()) respond(['success'=>true,'message'=>'Employee created']);
    respond(['success'=>false,'message'=>$stmt->error]);
    break;

  case 'read':
    $res = $conn->query("SELECT e.*, d.name AS department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id ORDER BY e.id DESC");
    respond($res ? $res->fetch_all(MYSQLI_ASSOC) : []);
    break;

  case 'readOneEmployee':
    $id = intval($_GET['id'] ?? 0);
    $res = $conn->query("SELECT e.*, d.name AS department_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.id=$id LIMIT 1");
    respond($res ? $res->fetch_assoc() : null);
    break;

  case 'updateEmployee':
    $id = intval($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $dept = $_POST['department_id'] ?: null;
    $pos = $_POST['position'] ?? null;
    $stmt = $conn->prepare("UPDATE employees SET name=?,email=?,department_id=?,position=? WHERE id=?");
    $stmt->bind_param("ssisi",$name,$email,$dept,$pos,$id);
    if ($stmt->execute()) respond(['success'=>true,'message'=>'Employee updated']);
    respond(['success'=>false,'message'=>$stmt->error]);
    break;

  case 'deleteEmployee':
    $id = intval($_GET['id'] ?? 0);
    if ($conn->query("DELETE FROM employees WHERE id=$id")) respond(['success'=>true,'message'=>'Employee deleted']);
    respond(['success'=>false,'message'=>$conn->error]);
    break;

  // === Departments ===
  case 'createDepartment':
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? null;
    $stmt = $conn->prepare("INSERT INTO departments (name,description) VALUES (?,?)");
    $stmt->bind_param("ss",$name,$desc);
    if ($stmt->execute()) respond(['success'=>true,'message'=>'Department created']);
    respond(['success'=>false,'message'=>$stmt->error]);
    break;

  case 'readDepartments':
    $res = $conn->query("SELECT * FROM departments ORDER BY id DESC");
    respond($res ? $res->fetch_all(MYSQLI_ASSOC) : []);
    break;

  case 'readOneDepartment':
    $id = intval($_GET['id'] ?? 0);
    $res = $conn->query("SELECT * FROM departments WHERE id=$id LIMIT 1");
    respond($res ? $res->fetch_assoc() : null);
    break;

  case 'updateDepartment':
    $id = intval($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? null;
    $stmt = $conn->prepare("UPDATE departments SET name=?,description=? WHERE id=?");
    $stmt->bind_param("ssi",$name,$desc,$id);
    if ($stmt->execute()) respond(['success'=>true,'message'=>'Department updated']);
    respond(['success'=>false,'message'=>$stmt->error]);
    break;

  case 'deleteDepartment':
    $id = intval($_GET['id'] ?? 0);
    if ($conn->query("DELETE FROM departments WHERE id=$id")) respond(['success'=>true,'message'=>'Department deleted']);
    respond(['success'=>false,'message'=>$conn->error]);
    break;

  // === Users ===
  case 'createUser':
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'employee';
    $dept = $_POST['department_id'] ?: null;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role,department_id) VALUES (?,?,?,?,?)");
    $stmt->bind_param("ssssi",$name,$email,$hash,$role,$dept);
    if ($stmt->execute()) respond(['success'=>true,'message'=>'User created']);
    respond(['success'=>false,'message'=>$stmt->error]);
    break;

  case 'readUsers':
    $res = $conn->query("SELECT u.*, d.name AS department_name FROM users u LEFT JOIN departments d ON u.department_id=d.id ORDER BY u.id DESC");
    respond($res ? $res->fetch_all(MYSQLI_ASSOC) : []);
    break;

  case 'readOneUser':
    $id = intval($_GET['id'] ?? 0);
    $res = $conn->query("SELECT u.*, d.name AS department_name FROM users u LEFT JOIN departments d ON u.department_id=d.id WHERE u.id=$id LIMIT 1");
    respond($res ? $res->fetch_assoc() : null);
    break;

  case 'updateUser':
    $id = intval($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? 'employee';
    $dept = $_POST['department_id'] ?: null;
    if (!empty($_POST['password'])) {
      $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $stmt = $conn->prepare("UPDATE users SET name=?,email=?,role=?,password=?,department_id=? WHERE id=?");
      $stmt->bind_param("ssssii",$name,$email,$role,$hash,$dept,$id);
    } else {
      $stmt = $conn->prepare("UPDATE users SET name=?,email=?,role=?,department_id=? WHERE id=?");
      $stmt->bind_param("sssii",$name,$email,$role,$dept,$id);
    }
    if ($stmt->execute()) respond(['success'=>true,'message'=>'User updated']);
    respond(['success'=>false,'message'=>$stmt->error]);
    break;

  case 'deleteUser':
    $id = intval($_GET['id'] ?? 0);
    if ($conn->query("DELETE FROM users WHERE id=$id")) respond(['success'=>true,'message'=>'User deleted']);
    respond(['success'=>false,'message'=>$conn->error]);
    break;

  default:
    respond(['success'=>false,'message'=>'Invalid action']);
}
