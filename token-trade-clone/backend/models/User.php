<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $email;
    public $password_hash;
    public $full_name;
    public $phone;
    public $country;
    public $balance;
    public $referral_code; // new property

    public function __construct($db) {
        $this->conn = $db;
    }

    // Generate unique referral code
    private function generateReferralCode($length = 8) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if code already exists
            $query = "SELECT id FROM " . $this->table_name . " WHERE referral_code = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$code]);
        } while ($stmt->rowCount() > 0);

        return $code;
    }

    // Check if email already exists
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->email]);

        return $stmt->rowCount() > 0;
    }

    // Register user
    public function register() {
        $query = "INSERT INTO " . $this->table_name . "
                  (email, password_hash, full_name, phone, country, balance, referral_code)
                  VALUES (:email, :password_hash, :full_name, :phone, :country, :balance, :referral_code)";

        $stmt = $this->conn->prepare($query);

        // Hash password
        $this->password_hash = password_hash($this->password_hash, PASSWORD_DEFAULT);

        // Generate unique referral code
        $this->referral_code = $this->generateReferralCode();

        // Bind values
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password_hash', $this->password_hash);
        $stmt->bindParam(':full_name', $this->full_name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':country', $this->country);
        $stmt->bindParam(':balance', $this->balance);
        $stmt->bindParam(':referral_code', $this->referral_code);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Login user
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);

        if ($stmt->rowCount() === 1) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password
            if (password_verify($password, $row['password_hash'])) {
                // Set user properties
                $this->id = $row['id'];
                $this->email = $row['email'];
                $this->full_name = $row['full_name'];
                $this->phone = $row['phone'];
                $this->country = $row['country'];
                $this->balance = $row['balance'];
                return true;
            }
        }

        return false;
    }

    // Create session and store in DB
    public function createSession($ip, $user_agent) {
        $token = bin2hex(random_bytes(32));
        $query = "INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent, expires_at)
                  VALUES (:user_id, :session_token, :ip_address, :user_agent, DATE_ADD(NOW(), INTERVAL 7 DAY))";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->id);
        $stmt->bindParam(':session_token', $token);
        $stmt->bindParam(':ip_address', $ip);
        $stmt->bindParam(':user_agent', $user_agent);

        if ($stmt->execute()) {
            return $token;
        }

        return false;
    }

    // Validate session
    public function validateSession($token) {
        $query = "SELECT u.* FROM user_sessions s
                  JOIN users u ON u.id = s.user_id
                  WHERE s.session_token = ? AND s.expires_at > NOW() LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$token]);

        if ($stmt->rowCount() === 1) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Set user properties
            $this->id = $row['id'];
            $this->email = $row['email'];
            $this->full_name = $row['full_name'];
            $this->phone = $row['phone'];
            $this->country = $row['country'];
            $this->balance = $row['balance'];

            return true;
        }

        return false;
    }

    // Logout user by deleting session token
    // Logout user by deleting session token
    public function logout($token) {
        $query = "DELETE FROM user_sessions WHERE session_token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);

        if ($stmt->execute()) {
            return ["success" => true, "message" => "Logout successful"];
        } else {
            return ["success" => false, "message" => "Logout failed"];
        }
    }


    // Return user profile
    public function getProfile() {
        return [
            "id" => $this->id,
            "email" => $this->email,
            "full_name" => $this->full_name,
            "phone" => $this->phone,
            "country" => $this->country,
            "balance" => (float) $this->balance
        ];
    }
}
?>
