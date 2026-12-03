<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, full_name, email, phone, role, created_at FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users(full_name, email, phone, password_hash, role) VALUES(?,?,?,?,?)'
        );
        $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'] ?: null,
            $data['password_hash'],
            $data['role'] ?? 'user',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET full_name = ?, phone = ? WHERE id = ?');
        return $stmt->execute([$data['full_name'], $data['phone'] ?: null, $id]);
    }
    private function throttleKeys(string $email,string $ip):array {return [hash('sha256','account:'.$email),hash('sha256','ip:'.$ip)];}
    public function loginAllowed(string $email,string $ip):bool {
        $q=$this->db->prepare('SELECT COUNT(*) FROM login_attempts WHERE throttle_key IN (?,?) AND attempts>=10 AND window_start>DATE_SUB(NOW(),INTERVAL 15 MINUTE)');
        $q->execute($this->throttleKeys($email,$ip));return (int)$q->fetchColumn()===0;
    }
    public function loginFailed(string $email,string $ip):void {
        $q=$this->db->prepare('INSERT INTO login_attempts(throttle_key,attempts,window_start) VALUES(?,1,NOW()) ON DUPLICATE KEY UPDATE attempts=IF(window_start<DATE_SUB(NOW(),INTERVAL 15 MINUTE),1,attempts+1), window_start=IF(window_start<DATE_SUB(NOW(),INTERVAL 15 MINUTE),NOW(),window_start)');
        foreach($this->throttleKeys($email,$ip) as $key)$q->execute([$key]);
        $this->db->exec('DELETE FROM login_attempts WHERE window_start<DATE_SUB(NOW(),INTERVAL 1 DAY) LIMIT 100');
    }
}
