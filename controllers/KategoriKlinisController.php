<?php
require_once __DIR__ . '/../models/class.kategori_klinis_OOP.php';

class KategoriKlinisController {
    private $model;

    public function __construct($db) {
        $this->model = new KategoriKlinis($db);
    }

    public function index() {
        return $this->model->getAll();
    }

    public function store($id, $nama) {
        return $this->model->create($id, $nama);
    }

    public function edit($id) {
        return $this->model->getById($id);
    }

    public function update($id, $nama) {
        return $this->model->update($id, $nama);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
?>
