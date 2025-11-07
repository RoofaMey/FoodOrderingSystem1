<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\MenuItemModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerCartController extends BaseController
{
    private CartItemModel $cartItems;
    private MenuItemModel $menuItems;
    private OrderModel $orders;
    private OrderItemModel $orderItems;

    public function __construct()
    {
        $this->cartItems = new CartItemModel();
        $this->menuItems = new MenuItemModel();
        $this->orders = new OrderModel();
        $this->orderItems = new OrderItemModel();
    }

    public function index(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $items = $this->cartItems
            ->select('customer_cart_items.id, customer_cart_items.menu_item_id, customer_cart_items.quantity, customer_cart_items.selected, menu_items.name, menu_items.price, menu_items.image')
            ->join('menu_items', 'menu_items.id = customer_cart_items.menu_item_id', 'left')
            ->where('customer_cart_items.customer_id', $customerId)
            ->orderBy('customer_cart_items.created_at', 'ASC')
            ->findAll();

        $formatted = array_map(static function (array $item): array {
            return [
                'id' => (int) $item['id'],
                'menu_item_id' => $item['menu_item_id'] !== null ? (int) $item['menu_item_id'] : null,
                'name' => $item['name'] ?? 'Unknown Item',
                'quantity' => (int) $item['quantity'],
                'selected' => (bool) $item['selected'],
                'price' => isset($item['price']) ? (float) $item['price'] : 0.0,
                'image' => $item['image'] ?? null,
            ];
        }, $items);

        return $this->response->setJSON(['success' => true, 'items' => $formatted]);
    }

    public function add(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $menuItemId = isset($payload['menu_item_id']) ? (int) $payload['menu_item_id'] : 0;
        $quantity = isset($payload['quantity']) ? max(1, (int) $payload['quantity']) : 1;

        if ($menuItemId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid menu item.']);
        }

        $menuItem = $this->menuItems->find($menuItemId);
        if (!$menuItem) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Menu item not found.']);
        }

        $existing = $this->cartItems
            ->where('customer_id', $customerId)
            ->where('menu_item_id', $menuItemId)
            ->first();

        if ($existing) {
            $this->cartItems->update($existing['id'], ['quantity' => (int) $existing['quantity'] + $quantity]);
        } else {
            $this->cartItems->insert([
                'customer_id' => $customerId,
                'menu_item_id' => $menuItemId,
                'quantity' => $quantity,
                'selected' => 0,
            ]);
        }

        return $this->index();
    }

    public function updateQuantity(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $itemId = isset($payload['item_id']) ? (int) $payload['item_id'] : 0;
        $quantity = isset($payload['quantity']) ? (int) $payload['quantity'] : 0;

        if ($itemId <= 0 || $quantity <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid payload.']);
        }

        $item = $this->cartItems
            ->where('id', $itemId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$item) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Cart item not found.']);
        }

        $this->cartItems->update($itemId, ['quantity' => $quantity]);

        return $this->index();
    }

    public function toggleSelect(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $itemId = isset($payload['item_id']) ? (int) $payload['item_id'] : 0;
        $selected = !empty($payload['selected']);

        if ($itemId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid payload.']);
        }

        $item = $this->cartItems
            ->where('id', $itemId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$item) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Cart item not found.']);
        }

        $this->cartItems->update($itemId, ['selected' => $selected ? 1 : 0]);

        return $this->index();
    }

    public function selectAll(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $selected = !empty($payload['selected']);

        $this->cartItems
            ->where('customer_id', $customerId)
            ->set(['selected' => $selected ? 1 : 0])
            ->update();

        return $this->index();
    }

    public function remove(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $itemId = isset($payload['item_id']) ? (int) $payload['item_id'] : 0;

        if ($itemId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid payload.']);
        }

        $item = $this->cartItems
            ->where('id', $itemId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$item) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Cart item not found.']);
        }

        $this->cartItems->delete($itemId);

        return $this->index();
    }

    public function checkout(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $selectedItems = $this->cartItems
            ->select('customer_cart_items.*, menu_items.name, menu_items.price, menu_items.id as menuId')
            ->join('menu_items', 'menu_items.id = customer_cart_items.menu_item_id', 'left')
            ->where('customer_cart_items.customer_id', $customerId)
            ->where('customer_cart_items.selected', 1)
            ->findAll();

        if (empty($selectedItems)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'No items selected.']);
        }

        $subtotal = 0.0;
        $itemsPayload = [];
        foreach ($selectedItems as $item) {
            $price = isset($item['price']) ? (float) $item['price'] : 0.0;
            $lineTotal = $price * (int) $item['quantity'];
            $subtotal += $lineTotal;
            $itemsPayload[] = [
                'menu_item_id' => $item['menuId'] !== null ? (int) $item['menuId'] : null,
                'name' => $item['name'] ?? 'Unknown Item',
                'unit_price' => $price,
                'quantity' => (int) $item['quantity'],
            ];
        }

        $tax = round($subtotal * 0.05, 2);
        $total = round($subtotal + $tax, 2);

        $db = db_connect();
        $db->transStart();

        try {
            $orderId = $this->orders->insert([
                'customer_id' => $customerId,
                'order_number' => $this->generateOrderNumber(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'Pending',
            ], true);

            foreach ($itemsPayload as $item) {
                $this->orderItems->insert([
                    'order_id' => $orderId,
                    'menu_item_id' => $item['menu_item_id'],
                    'item_name' => $item['name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            $this->cartItems
                ->where('customer_id', $customerId)
                ->where('selected', 1)
                ->delete();

            $db->transComplete();
        } catch (DatabaseException $exception) {
            $db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to complete checkout.',
            ]);
        }

        if ($db->transStatus() === false) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Failed to complete checkout.',
            ]);
        }

        $order = $this->orders->find($orderId);
        $customerName = session()->get('customer_name') ?? 'Valued Customer';

        return $this->response->setJSON([
            'success' => true,
            'order' => [
                'id' => (int) $order['id'],
                'order_number' => $order['order_number'],
                'subtotal' => $order['subtotal'],
                'tax' => $order['tax'],
                'total' => $order['total'],
                'status' => $order['status'],
                'created_at' => $order['created_at'] ?? date('Y-m-d H:i:s'),
                'customer_name' => $customerName,
                'items' => $itemsPayload,
            ],
        ]);
    }

    public function cancel(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $orderId = isset($payload['order_id']) ? (int) $payload['order_id'] : 0;

        if ($orderId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid order.']);
        }

        $order = $this->orders
            ->where('customer_id', $customerId)
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Order not found.']);
        }

        if (in_array($order['status'], ['Completed', 'Cancelled'], true)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Order cannot be cancelled.']);
        }

        $this->orders->update($orderId, ['status' => 'Cancelled']);

        return $this->orderDetails($orderId);
    }

    public function orders(): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $orders = $this->orders
            ->where('customer_id', $customerId)
            ->orderBy('id', 'DESC')
            ->findAll();

        $orderIds = array_map(static fn ($order) => (int) $order['id'], $orders);

        $itemsByOrder = [];
        if (!empty($orderIds)) {
            $items = $this->orderItems
                ->whereIn('order_id', $orderIds)
                ->orderBy('order_id', 'ASC')
                ->findAll();

            foreach ($items as $item) {
                $itemsByOrder[(int) $item['order_id']][] = [
                    'name' => $item['item_name'],
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (float) $item['unit_price'],
                ];
            }
        }

        $formatted = array_map(static function (array $order) use ($itemsByOrder) {
            $orderId = (int) $order['id'];
            $items = $itemsByOrder[$orderId] ?? [];
            return [
                'id' => $orderId,
                'order_number' => $order['order_number'],
                'status' => $order['status'],
                'total' => (float) $order['total'],
                'created_at' => $order['created_at'],
                'items' => $items,
            ];
        }, $orders);

        return $this->response->setJSON(['success' => true, 'orders' => $formatted]);
    }

    public function orderDetails(int $orderId): ResponseInterface
    {
        $customerId = $this->getCustomerId();
        if ($customerId === null) {
            return $this->unauthorized();
        }

        $order = $this->orders
            ->where('customer_id', $customerId)
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Order not found.']);
        }

        $items = $this->orderItems
            ->where('order_id', $orderId)
            ->findAll();

        $formattedItems = array_map(static function (array $item): array {
            return [
                'name' => $item['item_name'],
                'quantity' => (int) $item['quantity'],
                'unit_price' => (float) $item['unit_price'],
            ];
        }, $items);

        return $this->response->setJSON([
            'success' => true,
            'order' => [
                'id' => (int) $order['id'],
                'order_number' => $order['order_number'],
                'status' => $order['status'],
                'subtotal' => (float) $order['subtotal'],
                'tax' => (float) $order['tax'],
                'total' => (float) $order['total'],
                'created_at' => $order['created_at'],
                'items' => $formattedItems,
            ],
        ]);
    }

    private function getCustomerId(): ?int
    {
        $customerId = session()->get('customer_id');
        return $customerId ? (int) $customerId : null;
    }

    private function unauthorized(): ResponseInterface
    {
        return $this->response->setStatusCode(401)->setJSON([
            'success' => false,
            'message' => 'Unauthorized',
        ]);
    }

    private function generateOrderNumber(): string
    {
        $last = $this->orders->selectMax('id')->first();
        $nextId = $last && isset($last['id']) ? ((int) $last['id']) + 1 : 1;
        return 'ME' . str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
    }
}
