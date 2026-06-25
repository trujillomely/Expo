<?php

require_once ROOT_PATH . '/app/models/User.php';

class UserController {

    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function getAll()
    {
        echo json_encode(
            $this->userModel->getAll()
        );
    }

    public function getById()
    {
        $id = $_POST['id'];

        echo json_encode(
            $this->userModel->findById($id)
        );
    }

    public function create()
    {
        $result = $this->userModel->create($_POST);

        echo json_encode([
            'success' => $result
        ]);
    }

    public function update()
    {
        $result = $this->userModel->update(
            $_POST['id'],
            $_POST
        );

        echo json_encode([
            'success' => $result
        ]);
    }

    public function delete()
    {
        $result = $this->userModel->deactivate($_POST['id']);

        echo json_encode([
            'success' => $result
        ]);
    }

    public function activate()
    {
        $result = $this->userModel->activate($_POST['id']);

        echo json_encode([
            'success' => $result
        ]);
    }
}