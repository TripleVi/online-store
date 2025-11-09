<?php
class ProductController
{
    private $model;
    private $allowedTypes;

    public function __construct()
    {
        $this->model = new Product();
        global $allowedImageTypes;
        $this->allowedTypes = $allowedImageTypes;
    }

    public function index()
    {
        $products = $this->model->all();
        $count = count($products);
        require __DIR__ . '/../Views/product/index.php';
    }

    public function create()
    {
        require __DIR__ . '/../Views/product/create.php';
    }

    public function store()
    {
        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = trim($_POST['price'] ?? '');

        if ($name === '') $errors['name'] = 'Name is required.';
        if ($price === '') $errors['price'] = 'Price is required.';
        if (!is_numeric($price) || (float)$price < 0) $errors['price'] = 'Price must be a non-negative number.';

        // handle upload
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES['image'];
            if ($f['error'] !== UPLOAD_ERR_OK) $errors['image'] = 'Error uploading file.';
            else if (!in_array(mime_content_type($f['tmp_name']), $this->allowedTypes)) $errors['image'] = 'Only JPG/PNG/WEBP allowed.';
            else if ($f['size'] > UPLOAD_MAX_SIZE) $errors['image'] = 'Image must be <= ' . (UPLOAD_MAX_SIZE / 1024 / 1024) . 'MB.';
            else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $imageName = uniqid('p_', true) . '.' . $ext;
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $imageName);
            }
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name, 'description' => $desc, 'price' => $price];
            header('Location: ' . BASE_URL . '?action=create');
            exit;
        }

        $newId = $this->model->create([
            'name' => $name,
            'description' => $desc,
            'price' => number_format((float)$price, 2, '.', ''),
            'image' => $imageName
        ]);
        $_SESSION['success'] = 'Product created successfully.';
        header('Location: ' . BASE_URL);
        exit;
    }

    public function edit()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = $this->model->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            header('Location: ' . BASE_URL);
            exit;
        }
        require __DIR__ . '/../Views/product/edit.php';
    }

    public function update()
    {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $product = $this->model->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            header('Location: ' . BASE_URL);
            exit;
        }

        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = trim($_POST['price'] ?? '');
        if ($name === '') $errors['name'] = 'Name is required.';
        if ($price === '') $errors['price'] = 'Price is required.';
        if (!is_numeric($price) || (float)$price < 0) $errors['price'] = 'Price must be a non-negative number.';

        $imageName = $product['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES['image'];
            if ($f['error'] !== UPLOAD_ERR_OK) $errors['image'] = 'Error uploading file.';
            else if (!in_array(mime_content_type($f['tmp_name']), $this->allowedTypes)) $errors['image'] = 'Only JPG/PNG/WEBP allowed.';
            else if ($f['size'] > UPLOAD_MAX_SIZE) $errors['image'] = 'Image must be <= ' . (UPLOAD_MAX_SIZE / 1024 / 1024) . 'MB.';
            else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $imageName = uniqid('p_', true) . '.' . $ext;
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $imageName);
                if (!empty($product['image']) && file_exists(UPLOAD_DIR . '/' . $product['image'])) {
                    @unlink(UPLOAD_DIR . '/' . $product['image']);
                }
            }
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name, 'description' => $desc, 'price' => $price, 'id' => $id];
            header('Location: ' . BASE_URL . '?action=edit&id=' . $id);
            exit;
        }

        $this->model->update($id, ['name' => $name, 'description' => $desc, 'price' => number_format((float)$price, 2, '.', ''), 'image' => $imageName]);
        $_SESSION['success'] = 'Product updated successfully.';
        header('Location: ' . BASE_URL);
        exit;
    }

    public function delete()
    {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $product = $this->model->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            header('Location: ' . BASE_URL);
            exit;
        }
        if (!empty($product['image']) && file_exists(UPLOAD_DIR . '/' . $product['image'])) {
            @unlink(UPLOAD_DIR . '/' . $product['image']);
        }
        $this->model->delete($id);

        $_SESSION['success'] = 'Product deleted.';
        header('Location: ' . BASE_URL);
        exit;
    }
}
