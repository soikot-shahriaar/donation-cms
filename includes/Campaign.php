<?php
/**
 * Campaign Class
 * Handles campaign/purpose management operations
 */

require_once 'Database.php';

class Campaign {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Create new campaign
     */
    public function createCampaign($data) {
        $sql = "INSERT INTO campaigns (name, description, goal_amount, start_date, end_date, status) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['name'],
            $data['description'] ?? null,
            $data['goal_amount'] ?? null,
            $data['start_date'] ?? null,
            $data['end_date'] ?? null,
            $data['status'] ?? 'active'
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    /**
     * Get campaign by ID
     */
    public function getCampaignById($id) {
        $sql = "SELECT * FROM campaigns WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Update campaign
     */
    public function updateCampaign($id, $data) {
        $fields = [];
        $params = [];
        
        $allowedFields = ['name', 'description', 'goal_amount', 'start_date', 'end_date', 'status'];
        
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
        $sql = "UPDATE campaigns SET " . implode(", ", $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Delete campaign
     */
    public function deleteCampaign($id) {
        // Check if campaign has donations
        $donationCount = $this->db->getCount('donations', 'campaign_id = ?', [$id]);
        
        if ($donationCount > 0) {
            throw new Exception("Cannot delete campaign with existing donations");
        }
        
        $sql = "DELETE FROM campaigns WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get all campaigns with pagination
     */
    public function getAllCampaigns($page = 1, $limit = RECORDS_PER_PAGE, $status = '') {
        $offset = ($page - 1) * $limit;
        $whereClause = "1=1";
        $params = [];
        
        if (!empty($status)) {
            $whereClause .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql = "SELECT * FROM campaigns WHERE $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get total campaign count
     */
    public function getTotalCampaigns($status = '') {
        $whereClause = "1=1";
        $params = [];
        
        if (!empty($status)) {
            $whereClause .= " AND status = ?";
            $params[] = $status;
        }
        
        return $this->db->getCount('campaigns', $whereClause, $params);
    }
    
    /**
     * Get campaign with donation summary
     */
    public function getCampaignWithSummary($id) {
        $sql = "SELECT c.*, 
                       COUNT(d.id) as total_donations,
                       COALESCE(SUM(d.amount), 0) as total_raised,
                       CASE 
                           WHEN c.goal_amount > 0 THEN (COALESCE(SUM(d.amount), 0) / c.goal_amount * 100)
                           ELSE 0 
                       END as progress_percentage
                FROM campaigns c
                LEFT JOIN donations d ON c.id = d.campaign_id
                WHERE c.id = ?
                GROUP BY c.id";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get active campaigns for dropdown
     */
    public function getActiveCampaigns() {
        $sql = "SELECT id, name FROM campaigns WHERE status = 'active' ORDER BY name";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get campaign donations
     */
    public function getCampaignDonations($campaignId, $page = 1, $limit = RECORDS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT d.*, don.first_name, don.last_name, don.email
                FROM donations d
                JOIN donors don ON d.donor_id = don.id
                WHERE d.campaign_id = ?
                ORDER BY d.donation_date DESC, d.created_at DESC
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, [$campaignId, $limit, $offset]);
    }
    
    /**
     * Get total donations count for a campaign
     */
    public function getCampaignDonationsCount($campaignId) {
        return $this->db->getCount('donations', 'campaign_id = ?', [$campaignId]);
    }
    
    /**
     * Get campaign statistics
     */
    public function getCampaignStats() {
        $sql = "SELECT 
                    COUNT(*) as total_campaigns,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_campaigns,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_campaigns,
                    SUM(CASE WHEN status = 'paused' THEN 1 ELSE 0 END) as paused_campaigns
                FROM campaigns";
        
        return $this->db->fetch($sql);
    }
    
    /**
     * Get campaign performance report
     */
    public function getCampaignPerformance() {
        $sql = "SELECT c.id, c.name, c.goal_amount, c.status,
                       COUNT(d.id) as total_donations,
                       COALESCE(SUM(d.amount), 0) as total_raised,
                       CASE 
                           WHEN c.goal_amount > 0 THEN (COALESCE(SUM(d.amount), 0) / c.goal_amount * 100)
                           ELSE 0 
                       END as progress_percentage,
                       MIN(d.donation_date) as first_donation,
                       MAX(d.donation_date) as last_donation
                FROM campaigns c
                LEFT JOIN donations d ON c.id = d.campaign_id
                GROUP BY c.id
                ORDER BY total_raised DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Update campaign status
     */
    public function updateCampaignStatus($id, $status) {
        $validStatuses = ['active', 'completed', 'paused'];
        
        if (!in_array($status, $validStatuses)) {
            throw new Exception("Invalid campaign status");
        }
        
        $sql = "UPDATE campaigns SET status = ? WHERE id = ?";
        return $this->db->execute($sql, [$status, $id]);
    }
    
    /**
     * Get campaigns nearing end date
     */
    public function getCampaignsNearingEnd($days = 30) {
        $sql = "SELECT * FROM campaigns 
                WHERE status = 'active' 
                AND end_date IS NOT NULL 
                AND end_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
                AND end_date >= CURDATE()
                ORDER BY end_date ASC";
        
        return $this->db->fetchAll($sql, [$days]);
    }
}
?>

