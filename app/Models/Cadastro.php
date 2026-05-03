<?php

namespace App\Models;

use Core\Database;
use PDO;

class Cadastro
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM CADASTRO");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO CADASTRO (NOME, IDADE, ENDERECO, DATANASC)
            VALUES (?,?,?,?)
        ");

        return $stmt->execute([
            $data['nome'],
            $data['idade'],
            $data['endereco'],
            $data['datanasc']
        ]);
    }
}
