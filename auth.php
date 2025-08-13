db = $db;
    }
    
    public function login($email, $password) {
        try {
            $stmt = $this->db->query(
                "SELECT id, username, email, password, first_name, last_name, role, department_id, is_active 
                 FROM users WHERE email = ? AND is_active = TRUE", 
                [$email]
            );
            
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Update last login
                $this->db->query("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);
                
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['department_id'] = $user['department_id'];
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
                
                // Log login action
                $this->logAction($user['id'], 'login', 'user', $user['id']);
                
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }
    
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logAction($_SESSION['user_id'], 'logout', 'user', $_SESSION['user_id']);
        }
        
        session_destroy();
        return true;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        try {
            $stmt = $this->db->query(
                "SELECT u.*, d.name as department_name 
                 FROM users u 
                 LEFT JOIN departments d ON u.department_id = d.id 
                 WHERE u.id = ?", 
                [$_SESSION['user_id']]
            );
            
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get current user error: " . $e->getMessage());
            return null;
        }
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
    
    public function requireRole($roles) {
        $this->requireLogin();
        
        if (!in_array($_SESSION['role'], (array)$roles)) {
            header('HTTP/1.1 403 Forbidden');
            die('Access denied');
        }
    }
    
    public function register($userData) {
        try {
            // Check if user exists
            $stmt = $this->db->query(
                "SELECT id FROM users WHERE email = ? OR username = ?", 
                [$userData['email'], $userData['username']]
            );
            
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'User already exists'];
            }
            
            // Hash password
            $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
            
            // Insert user
            $stmt = $this->db->query(
                "INSERT INTO users (username, email, password, first_name, last_name, role, department_id) 
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                [
                    $userData['username'],
                    $userData['email'], 
                    $hashedPassword,
                    $userData['first_name'],
                    $userData['last_name'],
                    $userData['role'] ?? 'student',
                    $userData['department_id'] ?? null
                ]
            );
            
            $userId = $this->db->lastInsertId();
            $this->logAction($userId, 'register', 'user', $userId);
            
            return ['success' => true, 'user_id' => $userId];
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }
    
    private function logAction($userId, $action, $entityType = null, $entityId = null) {
        try {
            $this->db->query(
                "INSERT INTO system_logs (user_id, action, entity_type, entity_id, ip_address, user_agent) 
                 VALUES (?, ?, ?, ?, ?, ?)",
                [
                    $userId,
                    $action,
                    $entityType,
                    $entityId,
                    $_SERVER['REMOTE_ADDR'] ?? null,
                    $_SERVER['HTTP_USER_AGENT'] ?? null
                ]
            );
        } catch (Exception $e) {
            error_log("Log action error: " . $e->getMessage());
        }
    }
}

// Global auth instance
$auth = new Auth();
?>