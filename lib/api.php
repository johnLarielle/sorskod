<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($method === 'GET' && $action === 'list') {
    getAllBooks($conn);
} elseif ($method === 'GET' && $action === 'get' && isset($_GET['id'])) {
    getBook($conn, $_GET['id']);
} elseif ($method === 'POST' && $action === 'create') {
    createBook($conn);
} elseif ($method === 'POST' && $action === 'update' && isset($_GET['id'])) {
    updateBook($conn, $_GET['id']);
} elseif ($method === 'DELETE' && $action === 'delete' && isset($_GET['id'])) {
    deleteBook($conn, $_GET['id']);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Invalid endpoint']);
}

mysqli_close($conn);

function getAllBooks($conn) {
    $sql = "SELECT * FROM books ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $books = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $books[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $books]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch books']);
    }
}

function getBook($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "SELECT * FROM books WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $book = mysqli_fetch_assoc($result);
        echo json_encode(['success' => true, 'data' => $book]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
    }
}

function createBook($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data || empty($data['title']) || empty($data['author'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Title and Author are required']);
        return;
    }
    
    $title = mysqli_real_escape_string($conn, $data['title']);
    $author = mysqli_real_escape_string($conn, $data['author']);
    $isbn = isset($data['isbn']) ? mysqli_real_escape_string($conn, $data['isbn']) : '';
    $published_year = isset($data['published_year']) ? intval($data['published_year']) : null;
    $genre = isset($data['genre']) ? mysqli_real_escape_string($conn, $data['genre']) : '';
    $description = isset($data['description']) ? mysqli_real_escape_string($conn, $data['description']) : '';
    $cover_image = isset($data['cover_image']) ? mysqli_real_escape_string($conn, $data['cover_image']) : '';
    
    $sql = "INSERT INTO books (title, author, isbn, published_year, genre, description, cover_image) 
            VALUES ('$title', '$author', '$isbn', " . ($published_year ? $published_year : "NULL") . ", '$genre', '$description', '$cover_image')";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Book created', 'id' => mysqli_insert_id($conn)]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create book']);
    }
}

function updateBook($conn, $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid data']);
        return;
    }
    
    $id = mysqli_real_escape_string($conn, $id);
    $updates = [];
    
    if (isset($data['title'])) {
        $updates[] = "title = '" . mysqli_real_escape_string($conn, $data['title']) . "'";
    }
    if (isset($data['author'])) {
        $updates[] = "author = '" . mysqli_real_escape_string($conn, $data['author']) . "'";
    }
    if (isset($data['isbn'])) {
        $updates[] = "isbn = '" . mysqli_real_escape_string($conn, $data['isbn']) . "'";
    }
    if (isset($data['published_year'])) {
        $updates[] = "published_year = " . intval($data['published_year']);
    }
    if (isset($data['genre'])) {
        $updates[] = "genre = '" . mysqli_real_escape_string($conn, $data['genre']) . "'";
    }
    if (isset($data['description'])) {
        $updates[] = "description = '" . mysqli_real_escape_string($conn, $data['description']) . "'";
    }
    if (isset($data['cover_image'])) {
        $updates[] = "cover_image = '" . mysqli_real_escape_string($conn, $data['cover_image']) . "'";
    }
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['error' => 'No fields to update']);
        return;
    }
    
    $sql = "UPDATE books SET " . implode(', ', $updates) . " WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Book updated']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update book']);
    }
}

function deleteBook($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "DELETE FROM books WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Book deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete book']);
    }
}
?>

