<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requeted-With");
header("Content-Type: application/json");
require_once('../connection/connect.php');

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
  case 'GET':
    getUser();
    break;
  case 'POST':
    createUser();
    break;
  case 'PUT':
    updateUser();
    break;
  case 'DELETE':
    deleteUser();
    break;
  default:
    echo json_encode(['message' => 'Invalid Request Method']);
}


function getUser() {
  global $pdo;

  try {
    if(isset($_GET['id'])) {
      $id = $_GET['id'];

      $stmt = $pdo->prepare("select * from students where id=:id order by id");
      $stmt->execute([':id' => $id]);
      $result = $stmt->fetch(PDO::FETCH_ASSOC);

      if($result) {
        echo json_encode($result);
      }else {
        echo json_encode(['message' => 'User ID is not found']);
      }
    }else {
      $stmt = $pdo->prepare("select * from students");
      $stmt->execute();
      $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

      if($result) {
        echo json_encode($result);
      }else {
        echo json_encode(['message' => 'There are no user in lists']);
      }
    }
  }catch(PDOException $e) {
    die("Query failed: " . $e->getMessage());
  }
}

function createUser() {
  global $pdo;
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true); // <- associative array

  $f_name = isset($data['first_name']) ? trim($data['first_name']) : '';
  $l_name = isset($data['last_name'])  ? trim($data['last_name'])  : '';
  $age = isset($data['age'])        ? trim((string)$data['age']) : '';

  // Validate
  if ($f_name === '' || $l_name === '' || $age === '' || !ctype_digit($age)) {
    http_response_code(422);
    echo json_encode(['message' => 'Validation failed']);
    return;
  }

  $stmt = $pdo->prepare('insert into students(first_name, last_name, age) values (:first_name, :last_name, :age)');

  if($stmt->execute([
    ':first_name' => $f_name,
    ':last_name' => $l_name,
    ':age' => $age
  ])) {
    echo json_encode(['message' => 'Create user succesfully']);
  }else {
    echo json_encode(['message' => 'Unable to create user']);  }
} 

function updateUser() {
  global $pdo;
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true); // <- associative array


  $f_name = isset($data['first_name']) ? trim($data['first_name']) : '';
  $l_name = isset($data['last_name'])  ? trim($data['last_name'])  : '';
  $age = isset($data['age'])        ? trim((string)$data['age']) : '';

  if(empty($f_name) || empty($l_name) || empty($age)) {
    echo json_encode(['message' => 'Field cannot be empty']);
    return;
  }

  if(isset($_GET['id'])) {
    $id = $_GET['id'];

    try{
      $stmtUpdate = $pdo->prepare("update students set first_name=:first_name, last_name=:last_name, age=:age where id=:id");
      if($stmtUpdate->execute([
        ':first_name' => $f_name,
        ':last_name' => $l_name,
        ':age' => $age,
        ':id' => $id
      ])) {
        echo json_encode(['message' => "Updated successfully"]);
      }else {
      echo json_encode(['message' => "Failed to update"]);
      }
    }catch(PDOException $e) {
      echo 'Query Failed:' . $e->getMessage();
      echo json_encode(['message' => 'ID is not found!']);
    }
  }
  
}

function deleteUser() {
  global $pdo;

  if(isset($_GET['id'])){
    $id = $_GET['id'];

    try {
      $stmtDelete = $pdo->prepare('delete from students where id=:id');

      if($stmtDelete->execute([':id' => $id])) {
        echo json_encode(['message' => "User deleted successfully"]);
      }else {
        echo json_encode(['message' => "Unable to delete user"]);
      }
    } catch (PDOException $e) {
      echo 'Query Failed:' . $e->getMessage();
      echo json_encode(['message' => 'ID is not found!']);
    }
  }
}
?>