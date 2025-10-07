<?php
class Auth {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function registerUser($userData) {
        // Validate required fields
        $required = ['name', 'email', 'phone', 'password', 'gender', 'dob', 'address', 'cnic_passport', 'education'];
        foreach ($required as $field) {
            if (empty($userData[$field])) {
                throw new Exception("$field is required");
            }
        }

        // Validate email
        if (!Security::validateEmail($userData['email'])) {
            throw new Exception("Invalid email format");
        }

        // Validate phone (Pakistani format)
        if (!Security::validatePhone($userData['phone'])) {
            throw new Exception("Invalid Pakistani phone number format");
        }

        // Check if email exists
        $this->db->query("SELECT id FROM users WHERE email = :email");
        $this->db->bind(':email', $userData['email']);
        if ($this->db->single()) {
            throw new Exception("Email already registered");
        }

        // Hash password
        $passwordHash = password_hash($userData['password'], PASSWORD_BCRYPT);

        // Insert user
        $this->db->query("INSERT INTO users (name, email, phone, password_hash, gender, dob, address, cnic_passport, education, internet_speed, cpu, ram, os, storage, emergency_contact_name, emergency_contact_phone, consent_timestamp) VALUES (:name, :email, :phone, :password_hash, :gender, :dob, :address, :cnic, :education, :internet_speed, :cpu, :ram, :os, :storage, :emergency_name, :emergency_phone, NOW())");

        $this->db->bind(':name', Security::sanitizeInput($userData['name']));
        $this->db->bind(':email', $userData['email']);
        $this->db->bind(':phone', $userData['phone']);
        $this->db->bind(':password_hash', $passwordHash);
        $this->db->bind(':gender', $userData['gender']);
        $this->db->bind(':dob', $userData['dob']);
        $this->db->bind(':address', Security::sanitizeInput($userData['address']));
        $this->db->bind(':cnic', $userData['cnic_passport']);
        $this->db->bind(':education', Security::sanitizeInput($userData['education']));
        $this->db->bind(':internet_speed', $userData['internet_speed'] ?? null);
        $this->db->bind(':cpu', $userData['cpu'] ?? null);
        $this->db->bind(':ram', $userData['ram'] ?? null);
        $this->db->bind(':os', $userData['os'] ?? null);
        $this->db->bind(':storage', $userData['storage'] ?? null);
        $this->db->bind(':emergency_name', $userData['emergency_contact_name'] ?? null);
        $this->db->bind(':emergency_phone', $userData['emergency_contact_phone'] ?? null);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function loginUser($email, $password) {
        $this->db->query("SELECT * FROM users WHERE email = :email AND status = 'active'");
        $this->db->bind(':email', $email);
        $user = $this->db->single();

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            return true;
        }

        Security::logFailedLogin($email, $_SERVER['REMOTE_ADDR']);
        return false;
    }

    public function loginAdmin($email, $password) {
        $this->db->query("SELECT * FROM admin_users WHERE email = :email");
        $this->db->bind(':email', $email);
        $admin = $this->db->single();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            unset($admin['password_hash']);
            $_SESSION['admin'] = $admin;
            return true;
        }

        Security::logFailedLogin($email, $_SERVER['REMOTE_ADDR']);
        return false;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user']);
    }

    public static function isAdminLoggedIn() {
        return isset($_SESSION['admin']);
    }

    public function logout() {
        session_destroy();
        session_start();
    }
}
?>