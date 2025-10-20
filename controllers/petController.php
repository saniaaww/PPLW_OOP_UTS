<?php
require_once __DIR__ . '/../models/class.Pet_OOP.php';

class PetController {
    private $model;

    public function __construct($db) {
        $this->model = new Pet($db);
    }

    public function index() {
        return $this->model->getAll();
    }

    public function store($nama, $tgl_lahir, $warna, $jk, $idpemilik, $idras_hewan) {
        return $this->model->create($nama, $tgl_lahir, $warna, $jk, $idpemilik, $idras_hewan);
    }

    public function edit($id) {
        return $this->model->getById($id);
    }

    public function update($id, $nama, $tgl_lahir, $warna, $jk, $idpemilik, $idras_hewan) {
        return $this->model->update($id, $nama, $tgl_lahir, $warna, $jk, $idpemilik, $idras_hewan);
    }

    public function destroy($id) {
        return $this->model->delete($id);
    }

    // 🔽 Tambahan untuk dropdown
    public function getPemilikList() {
        return $this->model->getPemilikList();
    }

    public function getRasList() {
        return $this->model->getRasList();
    }
}
