<?php
require_once __DIR__ . '/../models/class.JenisHewan_OOP.php';

class JenisHewanController {
    private $model;

    public function __construct($db) {
        $this->model = new JenisHewan($db);
    }

    public function index() {
        return $this->model->read();
    }

    public function store($nama_jenis_hewan) {
        return $this->model->create($nama_jenis_hewan);
    }

    public function edit($id, $nama_jenis_hewan) {
        return $this->model->update($id, $nama_jenis_hewan);
    }

    public function destroy($id) {
        return $this->model->delete($id);
    }

    public function show($id) {
        return $this->model->find($id);
    }
}
