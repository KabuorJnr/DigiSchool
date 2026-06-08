<?php
/**
 * Student Model
 * Handles student data operations
 */

class Student
{
    private $db;

    public function __construct()
    {
        require_once __DIR__ . '/../config/Database.php';
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data)
    {
        try {
            $this->db->beginTransaction();

            // Create user
            $userSql = "INSERT INTO users (email, password, first_name, last_name, role, status) 
                       VALUES (?, ?, ?, ?, 'student', ?)";
            $userStmt = $this->db->prepare($userSql);
            $userStmt->execute([
                $data['email'],
                password_hash($data['password'] ?? 'password123', PASSWORD_BCRYPT),
                $data['first_name'] ?? '',
                $data['last_name'] ?? '',
                'active'
            ]);

            $userId = $this->db->lastInsertId();

            // Create student record
            $studentSql = "INSERT INTO students (user_id, admission_number, class_id, enrollment_date) 
                          VALUES (?, ?, ?, NOW())";
            $studentStmt = $this->db->prepare($studentSql);
            $studentStmt->execute([
                $userId,
                $data['admission_number'],
                $data['class_id'] ?? null
            ]);

            $this->db->commit();
            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findById($id)
    {
        $sql = "SELECT s.*, u.email, u.first_name, u.last_name, u.phone, u.address, c.name as class_name
                FROM students s
                JOIN users u ON s.user_id = u.id
                LEFT JOIN classes c ON s.class_id = c.id
                WHERE s.id = ? LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByAdmissionNumber($admissionNumber)
    {
        $sql = "SELECT s.*, u.email, u.first_name, u.last_name, c.name as class_name
                FROM students s
                JOIN users u ON s.user_id = u.id
                LEFT JOIN classes c ON s.class_id = c.id
                WHERE s.admission_number = ? LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$admissionNumber]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll($limit = 50, $offset = 0)
    {
        $sql = "SELECT s.id, s.admission_number, u.first_name, u.last_name, u.email, 
                       c.name as class_name, s.enrollment_date
                FROM students s
                JOIN users u ON s.user_id = u.id
                LEFT JOIN classes c ON s.class_id = c.id
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByClass($classId, $limit = 50, $offset = 0)
    {
        $sql = "SELECT s.id, s.admission_number, u.first_name, u.last_name, u.email, s.enrollment_date
                FROM students s
                JOIN users u ON s.user_id = u.id
                WHERE s.class_id = ?
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId, $limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $allowedFields = ['admission_number', 'class_id'];
        $updates = [];
        $values = [];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $updates[] = "$key = ?";
                $values[] = $value;
            }
        }

        if (empty($updates)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE students SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete($id)
    {
        try {
            $this->db->beginTransaction();

            // Get user_id
            $sql = "SELECT user_id FROM students WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                return false;
            }

            // Delete student record
            $sql = "DELETE FROM students WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);

            // Delete user record
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$result['user_id']]);

            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function count()
    {
        $sql = "SELECT COUNT(*) as count FROM students";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    public function countByClass($classId)
    {
        $sql = "SELECT COUNT(*) as count FROM students WHERE class_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
}
