-- Donation Tracking CMS Database Schema

CREATE DATABASE IF NOT EXISTS donation_cms;
USE donation_cms;

-- Users table for admin authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Donors table for donor information
CREATE TABLE donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    zip_code VARCHAR(10),
    country VARCHAR(50) DEFAULT 'USA',
    donor_type ENUM('individual', 'organization', 'foundation') DEFAULT 'individual',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Campaigns table for donation purposes/campaigns
CREATE TABLE campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    goal_amount DECIMAL(12,2),
    start_date DATE,
    end_date DATE,
    status ENUM('active', 'completed', 'paused') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Donations table for donation records
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    campaign_id INT,
    amount DECIMAL(12,2) NOT NULL,
    donation_date DATE NOT NULL,
    payment_method ENUM('cash', 'check', 'credit_card', 'bank_transfer', 'online', 'other') DEFAULT 'other',
    transaction_id VARCHAR(100),
    notes TEXT,
    receipt_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE SET NULL
);

-- Create indexes for better performance
CREATE INDEX idx_donors_email ON donors(email);
CREATE INDEX idx_donors_name ON donors(last_name, first_name);
CREATE INDEX idx_donations_donor ON donations(donor_id);
CREATE INDEX idx_donations_campaign ON donations(campaign_id);
CREATE INDEX idx_donations_date ON donations(donation_date);
CREATE INDEX idx_donations_amount ON donations(amount);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES 
('admin', 'admin@example.com', '$2y$10$LifSNecO19f9F7pi8Gq.Kek7JJOVCzaEJRS87E6eMyhxu69XZsP8K', 'System Administrator', 'admin');

-- Insert sample campaigns
INSERT INTO campaigns (name, description, goal_amount, start_date, end_date, status) VALUES 
('General Fund', 'General donations for operational expenses', 50000.00, '2025-01-01', '2025-12-31', 'active'),
('Emergency Relief', 'Emergency relief fund for disaster response', 25000.00, '2025-01-01', '2025-06-30', 'active'),
('Education Program', 'Supporting educational initiatives', 30000.00, '2025-03-01', '2025-12-31', 'active');

-- Insert sample donors
INSERT INTO donors (first_name, last_name, email, phone, address, city, state, zip_code, donor_type) VALUES 
('John', 'Smith', 'john.smith@email.com', '555-0101', '123 Main St', 'Anytown', 'CA', '90210', 'individual'),
('Jane', 'Doe', 'jane.doe@email.com', '555-0102', '456 Oak Ave', 'Somewhere', 'NY', '10001', 'individual'),
('ABC Corporation', '', 'contact@abccorp.com', '555-0103', '789 Business Blvd', 'Corporate City', 'TX', '75001', 'organization');

-- Insert sample donations
INSERT INTO donations (donor_id, campaign_id, amount, donation_date, payment_method, notes) VALUES 
(1, 1, 500.00, '2025-01-15', 'credit_card', 'Monthly recurring donation'),
(2, 2, 1000.00, '2025-01-20', 'check', 'Emergency relief contribution'),
(3, 3, 2500.00, '2025-02-01', 'bank_transfer', 'Corporate sponsorship for education'),
(1, 1, 500.00, '2025-02-15', 'credit_card', 'Monthly recurring donation'),
(2, 1, 250.00, '2025-02-28', 'online', 'Additional general fund donation');

