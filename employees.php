<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Database configuration
$host = 'localhost';
$dbname = 'employee_management';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Function to normalize date format to YYYY-MM-DD
function normalizeDate($date) {
    if (empty($date) return null;
    
    // Remove any whitespace
    $date = trim($date);
    
    // Handle different date formats
    if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $date)) {
        // dd/mm/yyyy format
        $parts = explode('/', $date);
        if (count($parts) === 3) {
            $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
            $month = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
            $year = $parts[2];
            return "$year-$month-$day";
        }
    } elseif (preg_match('/^\d{4}-\d{1,2}-\d{1,2}$/', $date)) {
        // yyyy-mm-dd format
        $parts = explode('-', $date);
        if (count($parts) === 3) {
            $year = $parts[0];
            $month = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
            $day = str_pad($parts[2], 2, '0', STR_PAD_LEFT);
            return "$year-$month-$day";
        }
    } elseif (preg_match('/^\d{1,2}-\d{1,2}-\d{4}$/', $date)) {
        // mm-dd-yyyy format
        $parts = explode('-', $date);
        if (count($parts) === 3) {
            $month = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
            $day = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
            $year = $parts[2];
            return "$year-$month-$day";
        }
    }
    
    // Return original if no pattern matches
    return $date;
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Get all employees or a specific employee
        if(isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT e.*, s.firstname_fr as superior_firstname, s.lastname_fr as superior_lastname, 
                                  CONCAT(s.firstname_fr, ' ', s.lastname_fr) as superior_name
                                  FROM employees e 
                                  LEFT JOIN employees s ON e.superior_id = s.id 
                                  WHERE e.id = ?");
            $stmt->execute([$_GET['id']]);
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($employee) {
                echo json_encode($employee);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Employee not found']);
            }
        } else {
            $stmt = $pdo->query("SELECT e.*, s.firstname_fr as superior_firstname, s.lastname_fr as superior_lastname,
                                CONCAT(s.firstname_fr, ' ', s.lastname_fr) as superior_name
                                FROM employees e 
                                LEFT JOIN employees s ON e.superior_id = s.id
                                ORDER BY e.id");
            $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($employees);
        }
        break;
        
    case 'POST':
        // Create a new employee
        $input = json_decode(file_get_contents('php://input'), true);
        
        if(!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON input']);
            break;
        }
        
        // Normalize all date fields
        $date_fonction = normalizeDate($input['date_fonction'] ?? '');
        $recruitmentDate = normalizeDate($input['recruitmentDate'] ?? '');
        $lastGradeDate = normalizeDate($input['lastGradeDate'] ?? '');
        $birthDate = normalizeDate($input['birthDate'] ?? '');
        
        try {
            $stmt = $pdo->prepare("INSERT INTO employees (firstname_ar, lastname_ar, firstname_fr, lastname_fr, position, fonction, department, place_of_birth, wilaya_of_birth, status, email, phone, date_fonction, recruitmentDate, lastGradeDate, birthDate, superior_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $input['firstname_ar'] ?? '',
                $input['lastname_ar'] ?? '',
                $input['firstname_fr'] ?? '',
                $input['lastname_fr'] ?? '',
                $input['position'] ?? '',
                $input['fonction'] ?? '',
                $input['department'] ?? '',
                $input['place_of_birth'] ?? '',
                $input['wilaya_of_birth'] ?? '',
                $input['status'] ?? 'Active',
                $input['email'] ?? '',
                $input['phone'] ?? '',
                $date_fonction,
                $recruitmentDate,
                $lastGradeDate,
                $birthDate,
                $input['superior_id'] ?? null
            ]);
            
            $id = $pdo->lastInsertId();
            
            // Fetch the created employee with superior info
            $stmt = $pdo->prepare("SELECT e.*, CONCAT(s.firstname_fr, ' ', s.lastname_fr) as superior_name FROM employees e LEFT JOIN employees s ON e.superior_id = s.id WHERE e.id = ?");
            $stmt->execute([$id]);
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            
            http_response_code(201);
            echo json_encode($employee);
            
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create employee: ' . $e->getMessage()]);
        }
        break;
        
    case 'PUT':
        // Update an employee
        if(isset($_GET['id'])) {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if(!$input) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid JSON input']);
                break;
            }
            
            // Normalize all date fields
            $date_fonction = normalizeDate($input['date_fonction'] ?? '');
            $recruitmentDate = normalizeDate($input['recruitmentDate'] ?? '');
            $lastGradeDate = normalizeDate($input['lastGradeDate'] ?? '');
            $birthDate = normalizeDate($input['birthDate'] ?? '');
            
            try {
                $stmt = $pdo->prepare("UPDATE employees SET firstname_ar=?, lastname_ar=?, firstname_fr=?, lastname_fr=?, position=?, fonction=?, department=?, place_of_birth=?, wilaya_of_birth=?, status=?, email=?, phone=?, date_fonction=?, recruitmentDate=?, lastGradeDate=?, birthDate=?, superior_id=? WHERE id=?");
                
                $stmt->execute([
                    $input['firstname_ar'] ?? '',
                    $input['lastname_ar'] ?? '',
                    $input['firstname_fr'] ?? '',
                    $input['lastname_fr'] ?? '',
                    $input['position'] ?? '',
                    $input['fonction'] ?? '',
                    $input['department'] ?? '',
                    $input['place_of_birth'] ?? '',
                    $input['wilaya_of_birth'] ?? '',
                    $input['status'] ?? 'Active',
                    $input['email'] ?? '',
                    $input['phone'] ?? '',
                    $date_fonction,
                    $recruitmentDate,
                    $lastGradeDate,
                    $birthDate,
                    $input['superior_id'] ?? null,
                    $_GET['id']
                ]);
                
                if($stmt->rowCount() > 0) {
                    // Fetch the updated employee with superior info
                    $stmt = $pdo->prepare("SELECT e.*, CONCAT(s.firstname_fr, ' ', s.lastname_fr) as superior_name FROM employees e LEFT JOIN employees s ON e.superior_id = s.id WHERE e.id = ?");
                    $stmt->execute([$_GET['id']]);
                    $employee = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    echo json_encode($employee);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Employee not found or no changes made']);
                }
                
            } catch(PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to update employee: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Employee ID is required']);
        }
        break;
        
    case 'DELETE':
        // Delete an employee
        if(isset($_GET['id'])) {
            try {
                // First check if this employee is a superior to others
                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM employees WHERE superior_id = ?");
                $stmt->execute([$_GET['id']]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($result['count'] > 0) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Cannot delete employee who is a superior to other employees']);
                    break;
                }
                
                $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                
                if($stmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => 'Employee deleted successfully']);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Employee not found']);
                }
            } catch(PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to delete employee: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Employee ID is required']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}
?>