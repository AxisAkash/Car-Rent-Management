<?php
class OrderController extends Controller
{
    private function gate(): void { Auth::requireRole('member'); }

    public function create(string $carId): void
    {
        $this->gate();
        $car = (new Car())->find((int)$carId);
        if (!$car || $car['availability_status'] !== 'available') {
            Session::flash('error', 'This car is not available for rent.');
            redirect('/cars');
        }
        $this->view('orders/create', ['title' => 'Place Order', 'car' => $car, 'errors' => [], 'old' => []]);
    }

    public function store(string $carId): void
    {
        $this->gate();
        Csrf::requireValid();
        $car = (new Car())->find((int)$carId);
        if (!$car || $car['availability_status'] !== 'available') {
            Session::flash('error', 'This car is not available.');
            redirect('/cars');
        }
        $start = $_POST['start_date'] ?? '';
        $end = $_POST['end_date'] ?? '';
        $validator = new Validator();
        $validator->validDateRange($start, $end);
        if (!$validator->passes()) {
            $this->view('orders/create', ['title' => 'Place Order', 'car' => $car, 'errors' => $validator->errors, 'old' => $_POST]);
            return;
        }
        $days = Order::daysBetween($start, $end);
        $total = $days * (float)$car['price_per_day'];
        $orderId = (new Order())->createPending(Auth::id(), (int)$car['id'], $start, $end, $total);
        redirect('/orders/' . $orderId . '/invoice');
    }

    public function invoice(string $id): void
    {
        $this->gate();
        $orderModel = new Order();
        $order = $orderModel->findWithDetails((int)$id);
        if (!$order || !$orderModel->userOwns((int)$id, Auth::id())) {
            Session::flash('error', 'Order not found.');
            redirect('/profile');
        }
        $this->view('orders/invoice', ['title' => 'Invoice', 'order' => $order]);
    }

    public function cancel(string $id): void
    {
        $this->gate();
        Csrf::requireValid();
        $orderModel = new Order();
        if (!$orderModel->userOwns((int)$id, Auth::id())) {
            $this->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }
        $orderModel->cancel((int)$id);
        if ($this->isAjax()) {
            $this->json(['success' => true, 'message' => 'Order cancelled successfully.']);
        }
        Session::flash('success', 'Order cancelled successfully.');
        redirect('/');
    }

    public function payment(string $id): void
    {
        $this->gate();
        $order = (new Order())->findWithDetails((int)$id);
        if (!$order || (int)$order['user_id'] !== Auth::id() || $order['status'] !== 'pending') {
            Session::flash('error', 'Payment is not available for this order.');
            redirect('/profile');
        }
        $this->view('orders/payment', ['title' => 'Payment', 'order' => $order, 'errors' => []]);
    }

    public function pay(string $id): void
    {
        $this->gate();
        Csrf::requireValid();
        $orderModel = new Order();
        $order = $orderModel->findWithDetails((int)$id);
        if (!$order || (int)$order['user_id'] !== Auth::id() || $order['status'] !== 'pending') {
            Session::flash('error', 'Invalid order payment request.');
            redirect('/profile');
        }
        $method = $_POST['payment_method'] ?? '';
        $transactionId = trim($_POST['transaction_id'] ?? '');
        $errors = [];
        if (!in_array($method, Order::PAYMENT_METHODS, true)) {
            $errors['payment_method'] = 'Select a valid payment method.';
        }
        if ($method !== 'cash_on_delivery' && $transactionId === '') {
            $errors['transaction_id'] = 'Transaction ID is required for this payment method.';
        }
        if ($errors) {
            $this->view('orders/payment', ['title' => 'Payment', 'order' => $order, 'errors' => $errors]);
            return;
        }
        if ($transactionId === '') {
            $transactionId = 'COD-' . strtoupper(bin2hex(random_bytes(4)));
        }
        (new Payment())->create((int)$id, (float)$order['total_cost'], $method, $transactionId);
        $orderModel->confirm((int)$id, $method);
        redirect('/orders/' . $id . '/success');
    }

    public function success(string $id): void
    {
        $this->gate();
        $order = (new Order())->findWithDetails((int)$id);
        if (!$order || (int)$order['user_id'] !== Auth::id()) {
            redirect('/profile');
        }
        $this->view('orders/success', ['title' => 'Order Success', 'order' => $order]);
    }

    public function calculate(): void
    {
        Auth::requireLogin();
        Csrf::requireValid();
        $car = (new Car())->find((int)($_POST['car_id'] ?? 0));
        $start = $_POST['start_date'] ?? '';
        $end = $_POST['end_date'] ?? '';
        if (!$car || !$start || !$end || $end <= $start) {
            $this->json(['success' => false, 'message' => 'Select a valid date range.'], 422);
        }
        $days = Order::daysBetween($start, $end);
        $total = $days * (float)$car['price_per_day'];
        $this->json(['success' => true, 'days' => $days, 'total' => $total, 'formatted' => money($total)]);
    }
}
