<?php
/**
 * Donation Class
 * Handles donation record operations
 */

require_once 'Database.php';

class Donation {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Create new donation
     */
    public function createDonation($data) {
        $sql = "INSERT INTO donations (donor_id, campaign_id, amount, donation_date, payment_method, transaction_id, notes, receipt_sent) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['donor_id'],
            $data['campaign_id'] ?? null,
            $data['amount'],
            $data['donation_date'],
            $data['payment_method'] ?? 'other',
            $data['transaction_id'] ?? null,
            $data['notes'] ?? null,
            $data['receipt_sent'] ?? false
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    /**
     * Get donation by ID
     */
    public function getDonationById($id) {
        $sql = "SELECT d.*, 
                       don.first_name, don.last_name, don.email as donor_email,
                       c.name as campaign_name
                FROM donations d
                JOIN donors don ON d.donor_id = don.id
                LEFT JOIN campaigns c ON d.campaign_id = c.id
                WHERE d.id = ?";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Update donation
     */
    public function updateDonation($id, $data) {
        $fields = [];
        $params = [];
        
        $allowedFields = ['donor_id', 'campaign_id', 'amount', 'donation_date', 'payment_method', 'transaction_id', 'notes', 'receipt_sent'];
        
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
        $sql = "UPDATE donations SET " . implode(", ", $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Delete donation
     */
    public function deleteDonation($id) {
        $sql = "DELETE FROM donations WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get all donations with pagination and filters
     */
    public function getAllDonations($page = 1, $limit = RECORDS_PER_PAGE, $filters = []) {
        $offset = ($page - 1) * $limit;
        $whereClause = "1=1";
        $params = [];
        
        // Apply filters
        if (!empty($filters['donor_id'])) {
            $whereClause .= " AND d.donor_id = ?";
            $params[] = $filters['donor_id'];
        }
        
        if (!empty($filters['campaign_id'])) {
            $whereClause .= " AND d.campaign_id = ?";
            $params[] = $filters['campaign_id'];
        }
        
        if (!empty($filters['payment_method'])) {
            $whereClause .= " AND d.payment_method = ?";
            $params[] = $filters['payment_method'];
        }
        
        if (!empty($filters['date_from'])) {
            $whereClause .= " AND d.donation_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $whereClause .= " AND d.donation_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['amount_min'])) {
            $whereClause .= " AND d.amount >= ?";
            $params[] = $filters['amount_min'];
        }
        
        if (!empty($filters['amount_max'])) {
            $whereClause .= " AND d.amount <= ?";
            $params[] = $filters['amount_max'];
        }
        
        if (!empty($filters['search'])) {
            $whereClause .= " AND (don.first_name LIKE ? OR don.last_name LIKE ? OR don.email LIKE ? OR c.name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        $sql = "SELECT d.*, 
                       don.first_name, don.last_name, don.email as donor_email,
                       c.name as campaign_name
                FROM donations d
                JOIN donors don ON d.donor_id = don.id
                LEFT JOIN campaigns c ON d.campaign_id = c.id
                WHERE $whereClause
                ORDER BY d.donation_date DESC, d.created_at DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get total donations count with filters
     */
    public function getTotalDonations($filters = []) {
        $whereClause = "1=1";
        $params = [];
        
        // Apply same filters as getAllDonations
        if (!empty($filters['donor_id'])) {
            $whereClause .= " AND d.donor_id = ?";
            $params[] = $filters['donor_id'];
        }
        
        if (!empty($filters['campaign_id'])) {
            $whereClause .= " AND d.campaign_id = ?";
            $params[] = $filters['campaign_id'];
        }
        
        if (!empty($filters['payment_method'])) {
            $whereClause .= " AND d.payment_method = ?";
            $params[] = $filters['payment_method'];
        }
        
        if (!empty($filters['date_from'])) {
            $whereClause .= " AND d.donation_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $whereClause .= " AND d.donation_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['amount_min'])) {
            $whereClause .= " AND d.amount >= ?";
            $params[] = $filters['amount_min'];
        }
        
        if (!empty($filters['amount_max'])) {
            $whereClause .= " AND d.amount <= ?";
            $params[] = $filters['amount_max'];
        }
        
        if (!empty($filters['search'])) {
            $whereClause .= " AND (don.first_name LIKE ? OR don.last_name LIKE ? OR don.email LIKE ? OR c.name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        $sql = "SELECT COUNT(*) as total
                FROM donations d
                JOIN donors don ON d.donor_id = don.id
                LEFT JOIN campaigns c ON d.campaign_id = c.id
                WHERE $whereClause";
        
        $result = $this->db->fetch($sql, $params);
        return $result['total'];
    }
    
    /**
     * Get donation statistics
     */
    public function getDonationStats($dateFrom = null, $dateTo = null) {
        $whereClause = "1=1";
        $params = [];
        
        if ($dateFrom) {
            $whereClause .= " AND donation_date >= ?";
            $params[] = $dateFrom;
        }
        
        if ($dateTo) {
            $whereClause .= " AND donation_date <= ?";
            $params[] = $dateTo;
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_donations,
                    COALESCE(SUM(amount), 0) as total_amount,
                    COALESCE(AVG(amount), 0) as average_amount,
                    COALESCE(MIN(amount), 0) as min_amount,
                    COALESCE(MAX(amount), 0) as max_amount,
                    COUNT(DISTINCT donor_id) as unique_donors
                FROM donations 
                WHERE $whereClause";
        
        return $this->db->fetch($sql, $params);
    }
    
    /**
     * Get monthly donation summary
     */
    public function getMonthlyDonationSummary($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $sql = "SELECT 
                    MONTH(donation_date) as month,
                    MONTHNAME(donation_date) as month_name,
                    COUNT(*) as total_donations,
                    COALESCE(SUM(amount), 0) as total_amount
                FROM donations 
                WHERE YEAR(donation_date) = ?
                GROUP BY MONTH(donation_date), MONTHNAME(donation_date)
                ORDER BY MONTH(donation_date)";
        
        return $this->db->fetchAll($sql, [$year]);
    }
    
    /**
     * Get recent donations
     */
    public function getRecentDonations($limit = 10) {
        $sql = "SELECT d.*, 
                       don.first_name, don.last_name, don.email as donor_email,
                       c.name as campaign_name
                FROM donations d
                JOIN donors don ON d.donor_id = don.id
                LEFT JOIN campaigns c ON d.campaign_id = c.id
                ORDER BY d.created_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Get donations by payment method
     */
    public function getDonationsByPaymentMethod($dateFrom = null, $dateTo = null) {
        $whereClause = "1=1";
        $params = [];
        
        if ($dateFrom) {
            $whereClause .= " AND donation_date >= ?";
            $params[] = $dateFrom;
        }
        
        if ($dateTo) {
            $whereClause .= " AND donation_date <= ?";
            $params[] = $dateTo;
        }
        
        $sql = "SELECT 
                    payment_method,
                    COUNT(*) as total_donations,
                    COALESCE(SUM(amount), 0) as total_amount
                FROM donations 
                WHERE $whereClause
                GROUP BY payment_method
                ORDER BY total_amount DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Mark receipt as sent
     */
    public function markReceiptSent($id) {
        $sql = "UPDATE donations SET receipt_sent = 1 WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get donations without receipts
     */
    public function getDonationsWithoutReceipts($limit = 50) {
        $sql = "SELECT d.*, 
                       don.first_name, don.last_name, don.email as donor_email,
                       c.name as campaign_name
                FROM donations d
                JOIN donors don ON d.donor_id = don.id
                LEFT JOIN campaigns c ON d.campaign_id = c.id
                WHERE d.receipt_sent = 0 AND don.email IS NOT NULL AND don.email != ''
                ORDER BY d.donation_date DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Get donation trends (daily totals for a date range)
     */
    public function getDonationTrends($dateFrom, $dateTo) {
        $sql = "SELECT 
                    donation_date,
                    COUNT(*) as daily_donations,
                    COALESCE(SUM(amount), 0) as daily_amount
                FROM donations 
                WHERE donation_date BETWEEN ? AND ?
                GROUP BY donation_date
                ORDER BY donation_date";
        
        return $this->db->fetchAll($sql, [$dateFrom, $dateTo]);
    }
}
?>

