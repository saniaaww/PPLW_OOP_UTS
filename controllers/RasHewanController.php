<?php
// controllers/RasHewanController.php
require_once __DIR__ . '/../models/class.RasHewan_OOP.php';

class RasHewanController {
    private $model;

    public function __construct($db) {
        $this->model = new RasHewan($db);
    }

    public function index() {
        return $this->model->read();
    }

    public function store($nama_ras, $idjenis_hewan) {
        return $this->model->create($nama_ras, $idjenis_hewan);
    }

    public function show($idras_hewan) {
        return $this->model->find($idras_hewan);
    }

    public function update($idras_hewan, $nama_ras, $idjenis_hewan) {
        return $this->model->update($idras_hewan, $nama_ras, $idjenis_hewan);
    }

    public function destroy($idras_hewan) {
        return $this->model->delete($idras_hewan);
    }

    public function getJenisHewan() {
        return $this->model->getJenisHewan();
    }
}
