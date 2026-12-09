<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
    }

    // Hiển thị danh sách sản phẩm và bộ lọc
    public function index() {
        $selectedCategory = isset($_GET['category_id']) && $_GET['category_id'] !== '' 
                            ? (int)$_GET['category_id'] 
                            : null;

        $categories = $this->categoryModel->getAll();
        $products = $this->productModel->getAll($selectedCategory);

        require_once __DIR__ . '/../views/products/index.php';
    }

    // Xử lý thêm mới sản phẩm
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);
            $categoryId = (int)($_POST['category_id'] ?? 0);

            if ($name !== '' && $price >= 0 && $quantity >= 0 && $categoryId > 0) {
                $this->productModel->create($name, $price, $quantity, $categoryId);
                header("Location: index.php?msg=added");
                exit;
            }
        }
        header("Location: index.php?msg=error");
        exit;
    }

    // Xử lý xóa sản phẩm
    public function delete() {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            if ($id > 0) {
                $this->productModel->delete($id);
                header("Location: index.php?msg=deleted");
                exit;
            }
        }
        header("Location: index.php");
        exit;
    }
}
