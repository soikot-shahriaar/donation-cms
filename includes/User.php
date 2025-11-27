<?php
/**
 * User Class
 * Handles user authentication and management
 */

require_once 'Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Authenticate user login
     */
    public function login($username, $password) {
        $sql = "SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1";
        $user = $this->db->fetch($sql, [$username, $username]);
        
        if ($user && verifyPassword($password, $user['password_hash'])) {
            // Update last login
            $this->updateLastLogin($user['id']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     */
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ? AND is_active = 1";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get user by username
     */
    public function getUserByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = ? AND is_active = 1";
        return $this->db->fetch($sql, [$username]);
    }
    
    /**
     * Get user by email
     */
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ? AND is_active = 1";
        return $this->db->fetch($sql, [$email]);
    }
    
    /**
     * Create new user
     */
    public function createUser($data) {
        // Check if username or email already exists
        if ($this->getUserByUsername($data['username'])) {
            throw new Exception("Username already exists");
        }
        
        if ($this->getUserByEmail($data['email'])) {
            throw new Exception("Email already exists");
        }
        
        $sql = "INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)";
        $params = [
            $data['username'],
            $data['email'],
            hashPassword($data['password']),
            $data['full_name'],
            $data['role'] ?? 'admin'
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    /**
     * Update user
     */
    public function updateUser($id, $data) {
        $fields = [];
        $params = [];
        
        if (isset($data['username'])) {
            $existing = $this->getUserByUsername($data['username']);
            if ($existing && $existing['id'] != $id) {
                throw new Exception("Username already exists");
            }
            $fields[] = "username = ?";
            $params[] = $data['username'];
        }
        
        if (isset($data['email'])) {
            $existing = $this->getUserByEmail($data['email']);
            if ($existing && $existing['id'] != $id) {
                throw new Exception("Email already exists");
            }
            $fields[] = "email = ?";
            $params[] = $data['email'];
        }
        
        if (isset($data['full_name'])) {
            $fields[] = "full_name = ?";
            $params[] = $data['full_name'];
        }
        
        if (isset($data['role'])) {
            $fields[] = "role = ?";
            $params[] = $data['role'];
        }
        
        if (isset($data['password']) && !empty($data['password'])) {
            $fields[] = "password_hash = ?";
            $params[] = hashPassword($data['password']);
        }
        
        if (isset($data['is_active'])) {
            $fields[] = "is_active = ?";
            $params[] = $data['is_active'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $params[] = $id;
        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Delete user (soft delete)
     */
    public function deleteUser($id) {
        $sql = "UPDATE users SET is_active = 0 WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get all users
     */
    public function getAllUsers($page = 1, $limit = RECORDS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT id, username, email, full_name, role, created_at, is_active 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Get total user count
     */
    public function getTotalUsers() {
        return $this->db->getCount('users', 'is_active = 1');
    }
    
    /**
     * Update last login time
     */
    private function updateLastLogin($userId) {
        $sql = "UPDATE users SET updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $this->db->execute($sql, [$userId]);
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        $user = $this->getUserById($userId);
        
        if (!$user || !verifyPassword($currentPassword, $user['password_hash'])) {
            throw new Exception("Current password is incorrect");
        }
        
        $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
        return $this->db->execute($sql, [hashPassword($newPassword), $userId]);
    }
}
?>

