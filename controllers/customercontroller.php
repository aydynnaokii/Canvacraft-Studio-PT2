<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['customer_num'] ?? ''))) {
            $this->model->create($_POST);
        }
        $this->index();
    }

    public function edit($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['original_customer_num'] ?? ''))) {
            $this->model->update($_POST);
        }
        $this->index();
    }

    public function delete($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            exit;
        }

        $this->model->delete($id);
        $this->index();
    }
}

?>
