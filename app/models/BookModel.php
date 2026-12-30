    <?php
    class  BookModel {
        private $conn;

        public function __construct($conn) {
            $this->conn = $conn;
        }

        public function getCategories() {
            return $this->conn->query("SELECT * FROM categories")->fetchAll();
        }

        public function isbnExists($isbn) {
            $stmt = $this->conn->prepare("SELECT book_id FROM books WHERE isbn = ?");
            $stmt->execute([$isbn]);
            return $stmt->fetch() !== false;
        }

        public function create($categoryId, $title, $author, $publisher, $year, $isbn, $description, $isActive) {
            $sql = "INSERT INTO books (category_id, title, author, publisher, publish_year, isbn, description, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$categoryId, $title, $author, $publisher, $year, $isbn, $description, $isActive]);
        }
    }