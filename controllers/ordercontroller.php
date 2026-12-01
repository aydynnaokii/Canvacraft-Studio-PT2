<?php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $detailModel;

    public function __construct() {
        $this->orderModel    = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel    = $this->model("staffmodel");
        $this->detailModel   = $this->model("orderdetailmodel");
    }

    public function index() {
        $this->view("orders", [
            "orders"    => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs"    => $this->staffModel->readAll()
        ]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['staff_num']) && !empty($_POST['customer_num'])) {
            $this->orderModel->create($_POST);
        }
        $this->index();
    }

    public function edit($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }

        $this->view("orders", [
            "aorder"    => $order,
            "orders"    => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs"    => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['order_num'])) {
            $this->orderModel->update($_POST);
        }
        $this->index();
    }

    public function delete($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);
        $this->index();
    }

    public function invoice($id = null) {
        if ($id === null || $id === '') {
            exit;
        }

        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }

        $details = $this->detailModel->readByOrder($id);

        $this->view("invoice", [
            "order"   => $order,
            "details" => $details
        ]);
    }
}

?>
