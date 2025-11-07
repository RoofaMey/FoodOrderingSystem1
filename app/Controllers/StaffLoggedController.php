<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class StaffLoggedController extends BaseController
{
    private OrderModel $orders;

    private OrderItemModel $orderItems;

    private const ACTIVE_STATUSES = ['Pending', 'In Prep'];

    private const COMPLETED_STATUSES = ['Completed', 'Claimed'];

    private const CANCELLED_STATUSES = ['Cancelled'];

    private const STATUS_TRANSITIONS = [
        'Pending' => ['In Prep'],
        'In Prep' => ['Completed'],
        'Completed' => ['Claimed'],
        'Claimed' => [],
        'Cancelled' => [],
    ];

    public function __construct()
    {
        $this->orders = new OrderModel();
        $this->orderItems = new OrderItemModel();
    }

    public function index()
    {
        if ($response = $this->requireStaffLogin()) {
            return $response;
        }

        $stats = $this->collectOrderStats();

        return view('Staff/StaffHome', ['stats' => $stats]);
    }

    public function active()
    {
        if ($response = $this->requireStaffLogin()) {
            return $response;
        }

        $orders = array_map(static function (array $order): array {
            $isPending = $order['status'] === 'Pending';
            $order['next_status'] = $isPending ? 'In Prep' : 'Completed';
            $order['action_label'] = $isPending ? 'Mark as In Prep' : 'Mark as Completed';
            return $order;
        }, $this->loadOrders(self::ACTIVE_STATUSES));

        $stats = $this->collectOrderStats();
        $notifications = $stats['notifications'] ?? 0;

        return view('Staff/StaffActive', [
            'orders' => $orders,
            'notifications' => $notifications,
        ]);
    }

    public function completed()
    {
        if ($response = $this->requireStaffLogin()) {
            return $response;
        }

        $orders = $this->loadOrders(self::COMPLETED_STATUSES);
        $stats = $this->collectOrderStats();
        $notifications = $stats['notifications'] ?? 0;

        return view('Staff/StaffCompleted', [
            'orders' => $orders,
            'notifications' => $notifications,
        ]);
    }

    public function profile()
    {
        if ($response = $this->requireStaffLogin()) {
            return $response;
        }

        $session = session();
        $stats = $this->collectOrderStats();
        $notifications = $stats['notifications'] ?? 0;

        $data = [
            'staff_name' => $session->get('staff_name'),
            'staff_email' => $session->get('staff_email'),
            'staff_role' => $session->get('staff_role'),
            'staff_status' => $session->get('staff_status'),
            'created_at' => $session->get('created_at'),
            'notifications' => $notifications,
        ];

        return view('Staff/StaffProfile', $data);
    }

    public function refund()
    {
        if ($response = $this->requireStaffLogin()) {
            return $response;
        }

        $orders = $this->loadOrders(self::CANCELLED_STATUSES);
        $stats = $this->collectOrderStats();
        $notifications = $stats['notifications'] ?? 0;

        return view('Staff/StaffRefund', [
            'orders' => $orders,
            'notifications' => $notifications,
        ]);
    }

    public function updateStatus(): ResponseInterface
    {
        if (!session()->get('isStaffLoggedIn')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Unauthorized.']);
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $orderId = isset($payload['order_id']) ? (int) $payload['order_id'] : 0;
        $targetStatus = isset($payload['status']) ? trim($payload['status']) : '';

        if ($orderId <= 0 || $targetStatus === '') {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid request.']);
        }

        $transitions = self::STATUS_TRANSITIONS;
        $allowedTargets = array_unique(array_merge(...array_values($transitions)));
        if (!in_array($targetStatus, $allowedTargets, true)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Unsupported status.']);
        }

        $order = $this->orders
            ->select('orders.*, customers.username as customer_name, customers.contact as customer_contact')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->where('orders.id', $orderId)
            ->first();

        if (!$order) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Order not found.']);
        }

        $currentStatus = $order['status'];
        if (!in_array($targetStatus, $transitions[$currentStatus] ?? [], true)) {
            return $this->response->setStatusCode(409)->setJSON(['success' => false, 'message' => 'Invalid status transition.']);
        }

        $this->orders->update($orderId, ['status' => $targetStatus]);
        $order['status'] = $targetStatus;

        $itemsRaw = $this->orderItems
            ->where('order_id', $orderId)
            ->orderBy('id', 'ASC')
            ->findAll();

        $itemsByOrder = [$orderId => array_map(fn (array $item): array => $this->buildItemPayload($item), $itemsRaw)];

        return $this->response->setJSON([
            'success' => true,
            'order' => $this->formatOrder($order, $itemsByOrder),
        ]);
    }

    private function requireStaffLogin(): ?RedirectResponse
    {
        if (!session()->get('isStaffLoggedIn')) {
            return redirect()->to(base_url('StaffLogin'));
        }

        return null;
    }

    private function collectOrderStats(): array
    {
        $totals = $this->orders
            ->select('status, COUNT(*) as total')
            ->groupBy('status')
            ->findAll();

        $map = [];
        foreach ($totals as $row) {
            $map[$row['status']] = (int) $row['total'];
        }

        $active = 0;
        foreach (self::ACTIVE_STATUSES as $status) {
            $active += $map[$status] ?? 0;
        }

        $completed = 0;
        foreach (self::COMPLETED_STATUSES as $status) {
            $completed += $map[$status] ?? 0;
        }

        $cancelled = 0;
        foreach (self::CANCELLED_STATUSES as $status) {
            $cancelled += $map[$status] ?? 0;
        }

        return [
            'active' => $active,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'notifications' => $map['Pending'] ?? 0,
        ];
    }

    private function loadOrders(array $statuses): array
    {
        $orders = $this->orders
            ->select('orders.*, customers.username as customer_name, customers.contact as customer_contact')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->whereIn('orders.status', $statuses)
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();

        if (empty($orders)) {
            return [];
        }

        $orderIds = array_map(static fn (array $order): int => (int) $order['id'], $orders);

        $items = $this->orderItems
            ->whereIn('order_id', $orderIds)
            ->orderBy('order_id', 'ASC')
            ->findAll();

        $itemsByOrder = [];
        foreach ($items as $item) {
            $orderId = (int) $item['order_id'];
            $itemsByOrder[$orderId][] = $this->buildItemPayload($item);
        }

        return array_map(fn (array $order): array => $this->formatOrder($order, $itemsByOrder), $orders);
    }

    private function formatOrder(array $order, array $itemsByOrder): array
    {
        $orderId = (int) $order['id'];

        $status = (string) ($order['status'] ?? '');
        $total = (float) $order['total'];
        $isCancelled = strcasecmp($status, 'Cancelled') === 0 || strcasecmp($status, 'Canceled') === 0;
        $compensation = $isCancelled ? 10.0 : 0.0;
        $refundTotal = $isCancelled ? max($total - $compensation, 0.0) : $total;
        $cancelledBy = $isCancelled ? ($order['customer_name'] ?? 'Customer') : '';

        return [
            'id' => $orderId,
            'order_number' => $order['order_number'],
            'customer_name' => $order['customer_name'] ?? 'Customer',
            'customer_contact' => $order['customer_contact'] ?? '',
            'status' => $status,
            'subtotal' => (float) $order['subtotal'],
            'tax' => (float) $order['tax'],
            'total' => $total,
            'compensation' => $compensation,
            'refund_total' => $refundTotal,
            'cancelled_by' => $cancelledBy,
            'created_at' => $order['created_at'],
            'items' => $itemsByOrder[$orderId] ?? [],
        ];
    }

    private function buildItemPayload(array $item): array
    {
        $unit = (float) $item['unit_price'];
        $quantity = (int) $item['quantity'];

        return [
            'name' => $item['item_name'],
            'quantity' => $quantity,
            'unit_price' => $unit,
            'line_total' => $unit * $quantity,
        ];
    }
}
