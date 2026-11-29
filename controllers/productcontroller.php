<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("products", ["products" => $records]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['product_num'] ?? ''))) {
            $this->model->create($_POST);
        }
        $this->index();
    }

    public function edit($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['original_product_num'] ?? ''))) {
            $this->model->update($_POST);
        }
        $this->index();
    }

    public function delete($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }

        $this->model->delete($id);
        $this->index();
    }
}

?>
