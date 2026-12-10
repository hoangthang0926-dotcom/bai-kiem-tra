<?php

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

class ShopController
{
    private ProductModel $productModel;
    private OrderModel $orderModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $this->productModel = new ProductModel();
        $this->orderModel = new OrderModel();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'index';
        $message = $_SESSION['flash_message'] ?? null;
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_message'], $_SESSION['flash_error']);

        switch ($action) {
            case 'add':
                $this->addToCart();
                break;

            case 'remove':
                $this->removeFromCart();
                break;

            case 'checkout':
                $this->checkout();
                break;

            case 'order_success':
                $this->renderOrderSuccess();
                break;

            case 'index':
            default:
                $this->renderShop($message, $error);
                break;
        }
    }

    private function addToCart(): void
    {
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $addQty = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        $addQty = ($addQty && $addQty > 0) ? $addQty : 1;

        if (!$productId) {
            $_SESSION['flash_error'] = 'Sản phẩm không hợp lệ.';
            $this->redirect('index.php');
        }

        $product = $this->productModel->getProductById($productId);
        if (!$product) {
            $_SESSION['flash_error'] = 'Không tìm thấy sản phẩm trong cơ sở dữ liệu.';
            $this->redirect('index.php');
        }

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $addQty;
        } else {
            $_SESSION['cart'][$productId] = [
                'id'       => (int) $product['id'],
                'name'     => $product['name'],
                'price'    => (float) $product['price'],
                'image'    => $product['image'] ?? 'keyboard.jpg',
                'quantity' => $addQty,
            ];
        }

        $_SESSION['flash_message'] = 'Đã thêm "' . $product['name'] . '" vào giỏ hàng.';
        $this->redirect('index.php');
    }

    private function removeFromCart(): void
    {
        $productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($productId && isset($_SESSION['cart'][$productId])) {
            $removedName = $_SESSION['cart'][$productId]['name'];
            unset($_SESSION['cart'][$productId]);
            $_SESSION['flash_message'] = 'Đã xóa "' . $removedName . '" khỏi giỏ hàng.';
        } else {
            $_SESSION['flash_error'] = 'Sản phẩm không có trong giỏ hàng.';
        }

        $this->redirect('index.php');
    }

    private function checkout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $customerName = trim($_POST['customer_name'] ?? '');
        $cart = $_SESSION['cart'];

        if (empty($cart)) {
            $_SESSION['flash_error'] = 'Giỏ hàng đang trống, không thể đặt hàng.';
            $this->redirect('index.php');
        }

        if ($customerName === '') {
            $_SESSION['flash_error'] = 'Vui lòng nhập tên khách hàng trước khi đặt hàng.';
            $this->redirect('index.php');
        }

        $totalAmount = $this->calculateCartTotal($cart);
        $orderId = $this->orderModel->createOrder($customerName, $totalAmount);

        $_SESSION['last_order'] = [
            'id'            => $orderId,
            'customer_name' => $customerName,
            'total_amount'  => $totalAmount,
            'items'         => array_values($cart),
        ];

        $_SESSION['cart'] = [];
        $this->redirect('index.php?action=order_success');
    }

    private function renderOrderSuccess(): void
    {
        $order = $_SESSION['last_order'] ?? null;
        if (!$order) {
            $this->redirect('index.php');
        }

        $cartCount = 0;
        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/order_success.php';
        require __DIR__ . '/../views/footer.php';
    }

    private function calculateCartTotal(array $cart): float
    {
        $total = 0.0;
        foreach ($cart as $item) {
            $total += ((float) $item['price']) * ((int) $item['quantity']);
        }
        return $total;
    }

    private function renderShop(?string $message, ?string $error): void
    {
        $products = $this->productModel->getAllProducts();
        $cart = $_SESSION['cart'];
        $cartTotal = $this->calculateCartTotal($cart);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/shop.php';
        require __DIR__ . '/../views/footer.php';
    }

    private function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
}