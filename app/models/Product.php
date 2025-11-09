<?php
class Product {
    private $pdo;

    public function __construct(){
        $this->pdo = getPDO();
    }

    public function all(){
        $stmt = $this->pdo->query('SELECT * FROM products ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find($id){
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function create($data){
        $stmt = $this->pdo->prepare('INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $data['name'], $data['description'], $data['price'], $data['image']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $data){
        $stmt = $this->pdo->prepare('UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?');
        return $stmt->execute([
            $data['name'], $data['description'], $data['price'], $data['image'], (int)$id
        ]);
    }

    public function delete($id){
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = ?');
        return $stmt->execute([(int)$id]);
    }
}
