<?php
/* 
=======================================================================
 PHPCRM — Open Source CRM Software
 Version: 8.1
 License: MIT Open Source License
 Developed & Maintained By: PHPCRM (https://www.phpcrm.com)
 
 Description:
 PHPCRM is an open-source Customer Relationship Management system 
 designed for businesses of all sizes to manage Leads, Customers, 
 Follow-ups, Tasks, Notes and Sales Operations with simplicity and speed.

 Features Included in Open Source Edition:
 - Customer Management
 - Lead Management
 - Tasks / Follow-ups
 - Notes & Activity Tracking
 - Dashboard with KPIs
 - Change Password & Secure Login

 This software is open for modification and extension. 
 You are free to customize, improve and commercially use it without fees
 as long as copyright notice remains preserved.

 Community Contribution:
 We welcome developers to contribute improvements, fixes and new modules.
 Visit our website for documentation, updates and support.

 Website: https://www.phpcrm.com
 Last Update: 29-11-2025
=======================================================================
*/
// app/models/Customer.php
class Customer
{
    protected $conn;
    protected $table = 'phpcrm_customers';

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all(): array
    {
        // Check if new structure exists
        $checkColumns = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'address'");
        $hasNewStructure = $checkColumns->num_rows > 0;
        
        if ($hasNewStructure) {
            // New structure
            $sql = "SELECT id, customer_code, name, email, phone, address, role, lead_status, user_status, 
                           next_followup_date, followup_notes, created_at
                    FROM {$this->table}
                    ORDER BY created_at DESC";
        } else {
            // Old structure - use old column names and provide defaults
            $sql = "SELECT id, customer_code, name, email, phone, 
                           company_address as address, role, 
                           'warm' as lead_status, user_status, 
                           NULL as next_followup_date, NULL as followup_notes, created_at
                    FROM {$this->table}
                    ORDER BY created_at DESC";
        }
        
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function create(array $data): bool
    {
        // Check if new columns exist, if not use old structure
        $checkColumns = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'address'");
        $hasNewStructure = $checkColumns->num_rows > 0;
        
        if ($hasNewStructure) {
            // New structure
            $sql = "INSERT INTO {$this->table}
                (customer_code, name, email, phone, address, role, lead_status, user_status, 
                 next_followup_date, followup_notes, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param(
                'ssssssssss',
                $data['customer_code'],
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['role'],
                $data['lead_status'],
                $data['user_status'],
                $data['next_followup_date'],
                $data['followup_notes']
            );
        } else {
            // Old structure - map new fields to old ones
            $sql = "INSERT INTO {$this->table}
                (customer_code, name, email, phone, company_address, role, user_status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param(
                'sssssss',
                $data['customer_code'],
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['address'], // Map address to company_address
                $data['role'],
                $data['user_status']
            );
        }
        
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
	
	
public function find($id)
{
    $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

public function update($id, array $data): bool
{
    // Check if new columns exist
    $checkColumns = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'address'");
    $hasNewStructure = $checkColumns->num_rows > 0;
    
    if ($hasNewStructure) {
        // New structure
        $sql = "UPDATE {$this->table}
                SET name=?, email=?, phone=?, address=?, role=?, lead_status=?, user_status=?, 
                    next_followup_date=?, followup_notes=?, updated_at=NOW()
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'sssssssssi',
            $data['name'], $data['email'], $data['phone'], $data['address'],
            $data['role'], $data['lead_status'], $data['user_status'], 
            $data['next_followup_date'], $data['followup_notes'], $id
        );
    } else {
        // Old structure - map new fields to old ones
        $sql = "UPDATE {$this->table}
                SET name=?, email=?, phone=?, company_address=?, role=?, user_status=?, updated_at=NOW()
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'ssssssi',
            $data['name'], $data['email'], $data['phone'], $data['address'],
            $data['role'], $data['user_status'], $id
        );
    }
    
    return $stmt->execute();
}

public function delete($id): bool
{
    $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}

public function getUpcomingFollowups($days = 7): array
{
    // Check if new columns exist
    $checkColumns = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'next_followup_date'");
    $hasFollowupColumns = $checkColumns->num_rows > 0;
    
    if ($hasFollowupColumns) {
        // Check if address column exists
        $checkAddress = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'address'");
        $hasAddress = $checkAddress->num_rows > 0;
        
        if ($hasAddress) {
            $addressField = 'address';
        } else {
            $addressField = 'company_address as address';
        }
        
        $sql = "SELECT id, customer_code, name, email, phone, {$addressField},
                       next_followup_date, followup_notes
                FROM {$this->table}
                WHERE next_followup_date IS NOT NULL 
                AND next_followup_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
                AND user_status = 'active'
                ORDER BY next_followup_date ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $days);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    return []; // Return empty if no followup columns
}

public function getOverdueFollowups(): array
{
    // Check if new columns exist
    $checkColumns = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'next_followup_date'");
    $hasFollowupColumns = $checkColumns->num_rows > 0;
    
    if ($hasFollowupColumns) {
        // Check if address column exists
        $checkAddress = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'address'");
        $hasAddress = $checkAddress->num_rows > 0;
        
        if ($hasAddress) {
            $addressField = 'address';
        } else {
            $addressField = 'company_address as address';
        }
        
        $sql = "SELECT id, customer_code, name, email, phone, {$addressField},
                       next_followup_date, followup_notes
                FROM {$this->table}
                WHERE next_followup_date IS NOT NULL 
                AND next_followup_date < CURDATE()
                AND user_status = 'active'
                ORDER BY next_followup_date ASC";
        
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    return []; // Return empty if no followup columns
}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
}
