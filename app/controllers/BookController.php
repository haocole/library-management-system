<?php
require_once __DIR__ . "/../models/BookModel.php";

class BookController {
    private $model;

    public function __construct($conn) {
        $this->model = new BookModel($conn);
    }

    public function index() {
        $books = $this->model->getAll();
        require __DIR__ . "/../views/books/book-list.php";
    }

    public function create() {
        $message = isset($_GET["success"]) ? "Thêm sách thành công" : "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $categoryId = (int)$_POST["category_id"];
            $title = trim($_POST["title"]);
            $author = trim($_POST["author"]);
            $publisher = trim($_POST["publisher"]);
            $description = trim($_POST["description"]);
            $isActive = isset($_POST["is_active"]) ? 1 : 0;
            $year = $_POST["publish_year"] == "" ? null : (int)$_POST["publish_year"];
            $isbn = trim($_POST["isbn"]) == "" ? null : trim($_POST["isbn"]);

            if ($title == "" || $author == "" || $categoryId <= 0) {
                $message = "Vui lòng nhập tên sách, tác giả và thể loại";
            } else if ($isbn != null && $this->model->isbnExists($isbn)) {
                $message = "ISBN này đã tồn tại";
            } else if ($this->model->create($categoryId, $title, $author, $publisher, $year, $isbn, $description, $isActive)) {
                header("Location: index.php?action=book-create&success=1");
                exit;
            } else {
                $message = "Thêm sách thất bại";
            }
        }

        $categories = $this->model->getCategories();
        require __DIR__ . "/../views/books/create.php";
    }
}