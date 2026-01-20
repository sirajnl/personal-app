<?php
/* 
=======================================================================
 PHPCRM — Open Source CRM Software
 Version: 8.1
 License: MIT Open Source License
 Developed & Maintained By: PHPCRM (https://www.phpcrm.com)
=======================================================================
*/

// app/models/Staff.php

class Staff
{
    protected $conn;
    protected $table = 'phpcrm_staff';

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 1 ORDER BY name ASC";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            return [];
        }
        
        $staff = [];
        while ($row = $result->fetch_assoc()) {
            $staff[] = $row;
        }
        return $staff;
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
        $stmt->close();
        return $staff ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (name, role, status) VALUES (?, ?, 1)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ss', $data['name'], $data['role']);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET name = ?, role = ?, status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssii', $data['name'], $data['role'], $data['status'], $id);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function delete(int $id): bool
    {
        // Soft delete - set status to 0
        $sql = "UPDATE {$this->table} SET status = 0 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
