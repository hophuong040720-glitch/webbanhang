<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index()
    {
        $products = $this->productModel->getProducts();

        include __DIR__ . '/../views/product/list.php';
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if ($product) {

            include __DIR__ . '/../views/product/show.php';

        } else {

            echo "Không thấy sản phẩm.";
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))
            ->getCategories();

        include __DIR__ . '/../views/product/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] == 0
            ) {

                $image = $this->uploadImage($_FILES['image']);

            } else {

                $image = "";
            }

            $result = $this->productModel->addProduct(
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if (is_array($result)) {

                $errors = $result;

                $categories = (new CategoryModel($this->db))
                    ->getCategories();

                include __DIR__ . '/../views/product/add.php';

            } else {

                header('Location: /webbanhang/public/Product');
            }
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);

        $categories = (new CategoryModel($this->db))
            ->getCategories();

        if ($product) {

            include __DIR__ . '/../views/product/edit.php';

        } else {

            echo "Không thấy sản phẩm.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] == 0
            ) {

                $image = $this->uploadImage($_FILES['image']);

            } else {

                $image = $_POST['existing_image'];
            }

            $edit = $this->productModel->updateProduct(
                $id,
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if ($edit) {

                header('Location: /webbanhang/public/Product');

            } else {

                echo "Đã xảy ra lỗi khi cập nhật sản phẩm.";
            }
        }
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id)) {

            header('Location: /webbanhang/public/Product');

        } else {

            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    private function uploadImage($file)
    {
        $target_dir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($target_dir)) {

            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . '_' . basename($file["name"]);

        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(
            pathinfo($target_file, PATHINFO_EXTENSION)
        );

        $check = getimagesize($file["tmp_name"]);

        if ($check === false) {

            throw new Exception(
                "File không phải hình ảnh."
            );
        }

        if ($file["size"] > 10 * 1024 * 1024) {

            throw new Exception(
                "Hình ảnh quá lớn."
            );
        }

        if (
            !in_array(
                $imageFileType,
                ["jpg", "jpeg", "png", "gif", "webp", "jfif"]
            )
        ) {

            throw new Exception(
                "Chỉ cho phép JPG, JPEG, PNG, GIF, WEBP."
            );
        }

        if (
            !move_uploaded_file(
                $file["tmp_name"],
                $target_file
            )
        ) {

            throw new Exception(
                "Upload ảnh thất bại."
            );
        }

        return 'uploads/' . $file_name;
    }

    public function addToCart($id)
    {
        $product = $this->productModel
            ->getProductById($id);

        if (!$product) {

            echo "Không tìm thấy sản phẩm.";
            return;
        }

        if (!isset($_SESSION['cart'])) {

            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id]['quantity']++;

        } else {

            $_SESSION['cart'][$id] = [

                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        header('Location: /webbanhang/public/Product/cart');
    }

    public function cart()
    {
        $cart = isset($_SESSION['cart'])
            ? $_SESSION['cart']
            : [];

        include __DIR__ . '/../views/product/cart.php';
    }

    public function checkout()
    {
        include __DIR__ . '/../views/product/checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];

            if (
                !isset($_SESSION['cart']) ||
                empty($_SESSION['cart'])
            ) {

                echo "Giỏ hàng trống.";
                return;
            }

            $this->db->beginTransaction();

            try {

                $query = "
                    INSERT INTO orders (
                        name,
                        phone,
                        address
                    )
                    VALUES (
                        :name,
                        :phone,
                        :address
                    )
                ";

                $stmt = $this->db->prepare($query);

                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);

                $stmt->execute();

                $order_id = $this->db->lastInsertId();

                foreach ($_SESSION['cart'] as $product_id => $item) {

                    $query = "
                        INSERT INTO order_details (
                            order_id,
                            product_id,
                            quantity,
                            price
                        )
                        VALUES (
                            :order_id,
                            :product_id,
                            :quantity,
                            :price
                        )
                    ";

                    $stmt = $this->db->prepare($query);

                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $product_id);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);

                    $stmt->execute();
                }

                unset($_SESSION['cart']);

                $this->db->commit();

                header(
                    'Location: /webbanhang/public/Product/orderConfirmation'
                );

            } catch (Exception $e) {

                $this->db->rollBack();

                echo "Đã xảy ra lỗi: "
                    . $e->getMessage();
            }
        }
    }

    public function orderConfirmation()
    {
        include __DIR__
            . '/../views/product/orderConfirmation.php';
    }
}