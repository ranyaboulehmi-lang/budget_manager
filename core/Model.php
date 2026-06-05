<?php
class Model {
    protected $table;
    protected $primaryKey = 'id';
    
    public function findAll() {
        $stmt = Database::query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }
    
    public function find($id) {
        $stmt = Database::query("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
        return $stmt->fetch();
    }
    
    public function save($data) {
        if(isset($data[$this->primaryKey]) && $this->find($data[$this->primaryKey])) {
            $sets = [];
            $params = [];
            foreach($data as $key => $value) {
                if($key != $this->primaryKey) {
                    $sets[] = "$key = ?";
                    $params[] = $value;
                }
            }
            $params[] = $data[$this->primaryKey];
            $sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE {$this->primaryKey} = ?";
            Database::query($sql, $params);
            return $data[$this->primaryKey];
        } else {
            $keys = array_keys($data);
            $placeholders = implode(', ', array_fill(0, count($keys), '?'));
            $sql = "INSERT INTO {$this->table} (" . implode(', ', $keys) . ") VALUES ($placeholders)";
            Database::query($sql, array_values($data));
            return Database::getInstance()->getConnection()->lastInsertId();
        }
    }
    
    public function delete($id) {
        Database::query("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
    }
}