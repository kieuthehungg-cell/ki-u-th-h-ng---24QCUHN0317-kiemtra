<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController
{
    private Product $productModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->productModel  = new Product();
        $this->categoryModel = new Category();
    }

    /** Danh sách + lọc theo danh mục */
    public function index(): void
    {
        $selectedCategory = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

        $categories = $this->categoryModel->all();
        $products   = $this->productModel->all($selectedCategory ?: null);

        $this->render('products/index', compact('categories', 'products', 'selectedCategory'));
    }

    /** Hiển thị form thêm mới */
    public function create(): void
    {
        $categories = $this->categoryModel->all();
        $errors = [];
        $old = ['name' => '', 'price' => '', 'quantity' => '', 'category_id' => ''];

        $this->render('products/create', compact('categories', 'errors', 'old'));
    }

    /** Xử lý lưu sản phẩm */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?action=create');
        }

        $old = [
            'name'        => trim($_POST['name'] ?? ''),
            'price'       => trim($_POST['price'] ?? ''),
            'quantity'    => trim($_POST['quantity'] ?? ''),
            'category_id' => trim($_POST['category_id'] ?? ''),
        ];
        $errors = $this->validate($old);

        if ($errors) {
            $categories = $this->categoryModel->all();
            $this->render('products/create', compact('categories', 'errors', 'old'));
            return;
        }

        $this->productModel->create(
            $old['name'],
            (float) $old['price'],
            (int) $old['quantity'],
            (int) $old['category_id']
        );

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã thêm sản phẩm thành công.'];
        $this->redirect('index.php');
    }

    /** Hiển thị form sửa */
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không tìm thấy sản phẩm.'];
            $this->redirect('index.php');
        }

        $categories = $this->categoryModel->all();
        $errors = [];
        $old = [
            'name'        => $product['name'],
            'price'       => (string) (int) $product['price'],
            'quantity'    => (string) $product['quantity'],
            'category_id' => (string) $product['category_id'],
        ];

        $this->render('products/edit', compact('categories', 'errors', 'old', 'id'));
    }

    /** Xử lý cập nhật sản phẩm */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->productModel->find($id)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không tìm thấy sản phẩm.'];
            $this->redirect('index.php');
        }

        $old = [
            'name'        => trim($_POST['name'] ?? ''),
            'price'       => trim($_POST['price'] ?? ''),
            'quantity'    => trim($_POST['quantity'] ?? ''),
            'category_id' => trim($_POST['category_id'] ?? ''),
        ];
        $errors = $this->validate($old);

        if ($errors) {
            $categories = $this->categoryModel->all();
            $this->render('products/edit', compact('categories', 'errors', 'old', 'id'));
            return;
        }

        $this->productModel->update(
            $id,
            $old['name'],
            (float) $old['price'],
            (int) $old['quantity'],
            (int) $old['category_id']
        );

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã cập nhật sản phẩm.'];
        $this->redirect('index.php');
    }

    /** Kiểm tra dữ liệu form, dùng chung cho thêm và sửa */
    private function validate(array $old): array
    {
        $errors = [];
        if ($old['name'] === '') {
            $errors['name'] = 'Vui lòng nhập tên sản phẩm.';
        }
        if (!is_numeric($old['price']) || (float) $old['price'] < 0) {
            $errors['price'] = 'Giá phải là số không âm.';
        }
        if (filter_var($old['quantity'], FILTER_VALIDATE_INT) === false || (int) $old['quantity'] < 0) {
            $errors['quantity'] = 'Số lượng phải là số nguyên không âm.';
        }
        if (!ctype_digit($old['category_id']) || !$this->categoryModel->exists((int) $old['category_id'])) {
            $errors['category_id'] = 'Vui lòng chọn danh mục hợp lệ.';
        }
        return $errors;
    }

    /** Xóa sản phẩm */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && $this->productModel->delete($id)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã xóa sản phẩm.'];
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không thể xóa sản phẩm.'];
            }
        }

        // Giữ nguyên bộ lọc danh mục sau khi xóa
        $cid = (int) ($_POST['category_id'] ?? 0);
        $this->redirect('index.php' . ($cid ? '?category_id=' . $cid : ''));
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . "/../views/$view.php";
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
}
