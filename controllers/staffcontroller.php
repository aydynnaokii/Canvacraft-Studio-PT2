<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("staffs", ["staffs" => $records]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['staff_num'] ?? ''))) {
            $this->model->create($_POST);
        }
        $this->index();
    }

    public function edit($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['original_staff_num'] ?? ''))) {
            $this->model->update($_POST);
        }
        $this->index();
    }

    public function delete($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);
        $this->index();
    }
}

?>
