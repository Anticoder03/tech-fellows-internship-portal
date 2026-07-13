<?php
// models/User.php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $role;
    public $first_name;
    public $last_name;
    public $email;
    public $password_hash;
    public $profile_image;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Register a new user
    public function register() {
        // Check if email exists
        $check_query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bindParam(":email", $this->email);
        $check_stmt->execute();
        
        if($check_stmt->rowCount() > 0) {
            return false; // Email already exists
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  SET role=:role, first_name=:first_name, last_name=:last_name, email=:email, password_hash=:password_hash";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));

        // Bind
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password_hash", $this->password_hash);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Login a user
    public function login($email, $password) {
        $query = "SELECT id, role, first_name, last_name, password_hash, profile_image 
                  FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($password, $row['password_hash'])) {
                // Set properties
                $this->id = $row['id'];
                $this->role = $row['role'];
                $this->first_name = $row['first_name'];
                $this->last_name = $row['last_name'];
                $this->email = $email;
                $this->profile_image = $row['profile_image'];
                return true;
            }
        }
        return false;
    }

    // Create related record based on role
    public function createRoleRecord($extra_data) {
        if ($this->role == 'mentor') {
            $query = "INSERT INTO mentors SET user_id=:user_id, department=:department";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $this->id);
            $stmt->bindParam(":department", $extra_data['department']);
            return $stmt->execute();
        } else if ($this->role == 'student') {
            $query = "INSERT INTO students SET user_id=:user_id, university=:university, start_date=:start_date, end_date=:end_date";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $this->id);
            $stmt->bindParam(":university", $extra_data['university']);
            $stmt->bindParam(":start_date", $extra_data['start_date']);
            $stmt->bindParam(":end_date", $extra_data['end_date']);
            return $stmt->execute();
        }
        return true; // Admin doesn't need an extra record immediately
    }
}
?>
