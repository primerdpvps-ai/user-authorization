<?php
class Security {
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function validatePhone($phone) {
        return preg_match('/^(\+92|0)[0-9]{10}$/', $phone);
    }

    public static function validateCNIC($cnic) {
        return preg_match('/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/', $cnic);
    }

    public static function logFailedLogin($email, $ip) {
        $db = new Database();
        $db->query("INSERT INTO failed_login_attempts (email, ip_address) VALUES (:email, :ip)");
        $db->bind(':email', $email);
        $db->bind(':ip', $ip);
        $db->execute();
    }
}
?>