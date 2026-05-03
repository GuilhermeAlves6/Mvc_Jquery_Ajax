<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    private $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function index()
    {
        $users = $this->model->all();

        if (isset($_GET['json'])) {
            header('Content-Type: application/json');
            echo json_encode($users);
            exit;
        }

        require('../app/Views/users/index.php');
    }

    public function edit($id)
    {
        $user = $this->model->find($id);
        require('../app/Views/users/edit.php');
    }

    public function create()
    {
        require('../app/Views/users/create.php');
    }

    public function show($id)
    {
        $user = $this->model->find($id);

        // AJUSTE: Retorno JSON para busca individual
        if (isset($_GET['json'])) {
            header('Content-Type: application/json');
            echo json_encode($user);
            exit;
        }

        require('../app/Views/users/show.php');
    }

    public function delete($id)
    {
        $this->model->delete($id);

        // AJUSTE: Retorno JSON para deleção via Postman
        if (isset($_GET['json'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'sucesso', 'mensagem' => 'Usuário deletado']);
            exit;
        }

        header('Location: /Mvc/public/user');
    }

    public function store()
    {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $data = $data ?? $_POST;

        if (!empty($data)) {
            $this->model->create($data);
        }

        if ($json || isset($_GET['json'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'sucesso', 'mensagem' => 'Usuário criado']);
            exit;
        }

        header('Location: /Mvc/public/user');
    }

    public function update($id)
    {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $data = $data ?? $_POST;

        if (!empty($data)) {
            $this->model->update($id, $data);
        }

        if ($json || isset($_GET['json'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'sucesso', 'mensagem' => 'Usuário atualizado']);
            exit;
        }

        header('Location: /Mvc/public/user');
    }
}
