<?php
/**
 * Donor Class
 * Handles donor management operations
 */

require_once 'Database.php';

class Donor {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Create new donor
     */
    public function createDonor($data) {
        // Check if email already exists (if provided)
        if (!empty($data['email']) && $this->getDonorByEmail($data['email'])) {
            throw new Exception("Email already exists");
        }
        
        $sql = "INSERT INTO donors (first_name, last_name, email, phone, address, city, state, zip_code, country, donor_type, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['zip_code'] ?? null,
            $data['country'] ?? 'USA',
            $data['donor_type'] ?? 'individual',
            $data['notes'] ?? null
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    /**
     * Get donor by ID
     */
    public function getDonorById($id) {
        $sql = "SELECT * FROM donors WHERE id = ? AND is_active = 1";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get donor by email
     */
    public function getDonorByEmail($email) {
        $sql = "SELECT * FROM donors WHERE email = ? AND is_active = 1";
        return $this->db->fetch($sql, [$email]);
    }
    
    /**
     * Update donor
     */
    public function updateDonor($id, $data) {
        // Check if email already exists (if provided and different)
        if (!empty($data['email'])) {
            $existing = $this->getDonorByEmail($data['email']);
            if ($existing && $existing['id'] != $id) {
                throw new Exception("Email already exists");
            }
        }
        
        $fields = [];
        $params = [];
        
        $allowedFields = ['first_name', 'last_name', 'email', 'phone', 'address', 'city', 'state', 'zip_code', 'country', 'donor_type', 'notes'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $params[] = $id;
        $sql = "UPDATE donors SET " . implode(", ", $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Delete donor (soft delete)
     */
    public function deleteDonor($id) {
        $sql = "UPDATE donors SET is_active = 0 WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get all donors with pagination and search
     */
    public function getAllDonors($page = 1, $limit = RECORDS_PER_PAGE, $search = '') {
        $offset = ($page - 1) * $limit;
        $whereClause = "is_active = 1";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
        }
        
        $sql = "SELECT * FROM donors WHERE $whereClause ORDER BY last_name, first_name LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get total donor count
     */
    public function getTotalDonors($search = '') {
        $whereClause = "is_active = 1";
        $params = [];
        
        if (!empty($search)) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
        }
        
        return $this->db->getCount('donors', $whereClause, $params);
    }
    
    /**
     * Get donor with donation summary
     */
    public function getDonorWithSummary($id) {
        $sql = "SELECT d.*, 
                       COUNT(don.id) as total_donations,
                       COALESCE(SUM(don.amount), 0) as total_amount,
                       MAX(don.donation_date) as last_donation_date
                FROM donors d
                LEFT JOIN donations don ON d.id = don.donor_id
                WHERE d.id = ? AND d.is_active = 1
                GROUP BY d.id";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get donor's donation history
     */
    public function getDonorDonations($donorId, $page = 1, $limit = RECORDS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT don.*, c.name as campaign_name
                FROM donations don
                LEFT JOIN campaigns c ON don.campaign_id = c.id
                WHERE don.donor_id = ?
                ORDER BY don.donation_date DESC, don.created_at DESC
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, [$donorId, $limit, $offset]);
    }
    
    /**
     * Get total donations count for a donor
     */
    public function getDonorDonationsCount($donorId) {
        return $this->db->getCount('donations', 'donor_id = ?', [$donorId]);
    }
    
    /**
     * Search donors by name or email
     */
    public function searchDonors($query, $limit = 10) {
        $sql = "SELECT id, first_name, last_name, email, donor_type
                FROM donors 
                WHERE is_active = 1 
                AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)
                ORDER BY last_name, first_name
                LIMIT ?";
        
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $limit]);
    }
    
    /**
     * Get donor statistics
     */
    public function getDonorStats() {
        $sql = "SELECT 
                    COUNT(*) as total_donors,
                    SUM(CASE WHEN donor_type = 'individual' THEN 1 ELSE 0 END) as individual_donors,
                    SUM(CASE WHEN donor_type = 'organization' THEN 1 ELSE 0 END) as organization_donors,
                    SUM(CASE WHEN donor_type = 'foundation' THEN 1 ELSE 0 END) as foundation_donors
                FROM donors 
                WHERE is_active = 1";
        
        return $this->db->fetch($sql);
    }
    
    /**
     * Get top donors by total donation amount
     */
    public function getTopDonors($limit = 10) {
        $sql = "SELECT d.id, d.first_name, d.last_name, d.email, d.donor_type,
                       COUNT(don.id) as total_donations,
                       COALESCE(SUM(don.amount), 0) as total_amount
                FROM donors d
                LEFT JOIN donations don ON d.id = don.donor_id
                WHERE d.is_active = 1
                GROUP BY d.id
                HAVING total_amount > 0
                ORDER BY total_amount DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
}
?>

