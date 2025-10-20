<?php
require_once __DIR__ . '/../models/class.RoleUser_OOP.php';

class RoleUserController {
    private $model;

    public function __construct($db) {
        $this->model = new RoleUser($db);
    }

    public function index() {
        return $this->model->read();
    }

    public function store($iduser, $idrole, $status) {
        return $this->model->create($iduser, $idrole, $status);
    }

    public function edit($idrole_user, $iduser, $idrole, $status) {
        return $this->model->update($idrole_user, $iduser, $idrole, $status);
    }

    public function destroy($idrole_user) {
        return $this->model->delete($idrole_user);
    }

    public function show($idrole_user) {
        return $this->model->find($idrole_user);
    }

    public function getUsers() {
        return $this->model->getUsers();
    }

    public function getRoles() {
        return $this->model->getRoles();
    }

}
