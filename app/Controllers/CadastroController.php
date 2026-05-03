<?php

namespace App\Controllers;

use App\Models\Cadastro;

class CadastroController
{
    private $model;

    public function __construct()
    {
        $this->model = new Cadastro();
    }

    public function index()
    {
        require('../app/Views/cadastro/index.php');
    }

    public function getDados()
    {
        header('Content-Type: application/json');
        echo json_encode($this->model->all());
    }

    public function setDados()
    {
        $data = $_POST;

        if (!empty($data)) {
            $this->model->create($data);
        }

        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
    }
}
