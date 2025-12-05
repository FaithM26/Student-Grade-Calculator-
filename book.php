<?php
// Book class definition remains the same
class Book {
    private $title;
    private $author;
    private $isbn;
    private $genre;

    public function __construct($title, $author, $isbn, $genre) {
        $this->title = $title;
        $this->author = $author;
        $this->isbn = $isbn;
        $this->genre = $genre;
    }

    public function getTitle() {
        return $this->title;
    }

    public function getAuthor() {
        return $this->author;
    }

    public function getIsbn() {
        return $this->isbn;
    }

    public function getGenre() {
        return $this->genre;
    }
}

// Database connection using PDO
function connectDatabase() {
    $host = 'localhost';
    $dbname = 'library';
    $username = 'root';
    $password = 'mysql';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Function to add book
function addBook($book) {
    $pdo = connectDatabase();

    try {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, isbn, genre) VALUES (?, ?, ?, ?)");
        $stmt->execute([$book->getTitle(), $book->getAuthor(), $book->getIsbn(), $book->getGenre()]);
        echo "Book added successfully!";
    } catch (PDOException $e) {
        echo "Failed to add book: " . $e->getMessage();
    }
}

// Function to display all books
function displayBooks() {
    $pdo = connectDatabase();

    try {
        $stmt = $pdo->query("SELECT * FROM books");
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($books) > 0) {
            echo "<h2>Library Books</h2>";
            foreach ($books as $book) {
                echo "<p>------------------------------</p>";
                echo "<p>Title: " . $book['title'] . "</p>";
                echo "<p>Author: " . $book['author'] . "</p>";
                echo "<p>ISBN: " . $book['isbn'] . "</p>";
                echo "<p>Genre: " . $book['genre'] . "</p>";
                echo "<p>------------------------------</p>";
            }
        } else {
            echo "No books available in the library.";
        }
    } catch (PDOException $e) {
        echo "Failed to retrieve books: " . $e->getMessage();
    }
}

// Function to search for a book by title
function searchBook($title) {
    $pdo = connectDatabase();

    try {
        $stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE ?");
        $searchTerm = "%" . $title . "%";
        $stmt->execute([$searchTerm]);
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($books) > 0) {
            echo "<h2>Search Results</h2>";
            foreach ($books as $book) {
                echo "<p>------------------------------</p>";
                echo "<p>Title: " . $book['title'] . "</p>";
                echo "<p>Author: " . $book['author'] . "</p>";
                echo "<p>ISBN: " . $book['isbn'] . "</p>";
                echo "<p>Genre: " . $book['genre'] . "</p>";
                echo "<p>------------------------------</p>";
            }
        } else {
            echo "No books found with that title.";
        }
    } catch (PDOException $e) {
        echo "Failed to search for book: " . $e->getMessage();
    }
}

// Handle form submissions

// Adding a book
if (isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $genre = $_POST['genre'];

    $book = new Book($title, $author, $isbn, $genre);
    addBook($book);
}

// Displaying all books
if (isset($_POST['display_books'])) {
    displayBooks();
}

// Searching for a book by title
if (isset($_GET['search_title'])) {
    $title = $_GET['search_title'];
    searchBook($title);
}
?>
