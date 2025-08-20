<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight request
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$dsn = "mysqli:host=localhost;dbname=blog_api;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Get path from clean URL or query parameter
$path = '';
if (isset($_GET['endpoint'])) {
    $path = $_GET['endpoint'];
} elseif (isset($_GET['path'])) {
    $path = $_GET['path'];
} else {
    $requestUri = $_SERVER['REQUEST_URI'];
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    $path = trim(str_replace($scriptName, '', parse_url($requestUri, PHP_URL_PATH)), '/');
}

$segments = explode('/', $path);

// Routing
switch ($segments[0]) {
    case 'authors':
        handleAuthors($method, $segments, $pdo);
        break;

    case 'posts':
        handlePosts($method, $segments, $pdo);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
}

// --------- HANDLERS ------------

function handleAuthors($method, $segments, $pdo) {
    if ($method === 'GET') {
        if (isset($segments[1]) && is_numeric($segments[1])) {
            getAuthorById($pdo, $segments[1]);
        } else {
            getAllAuthors($pdo);
        }
    } elseif ($method === 'POST') {
        createAuthor($pdo);
    } elseif ($method === 'PUT' && isset($segments[1])) {
        updateAuthor($pdo, $segments[1]);
    } elseif ($method === 'DELETE' && isset($segments[1])) {
        deleteAuthor($pdo, $segments[1]);
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method Not Allowed']);
    }
}

function handlePosts($method, $segments, $pdo) {
    if ($method === 'GET') {
        if (isset($segments[1]) && is_numeric($segments[1])) {
            getPostById($pdo, $segments[1]);
        } else {
            getAllPosts($pdo);
        }
    } elseif ($method === 'POST') {
        createPost($pdo);
    } elseif ($method === 'PUT' && isset($segments[1])) {
        updatePost($pdo, $segments[1]);
    } elseif ($method === 'DELETE' && isset($segments[1])) {
        deletePost($pdo, $segments[1]);
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method Not Allowed']);
    }
}

// --------- AUTHORS CRUD ------------

function getAllAuthors($pdo) {
    $stmt = $pdo->query("SELECT * FROM authors");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function getAuthorById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM authors WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}

function createAuthor($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['name']) || !isset($data['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing fields']);
        return;
    }
    $stmt = $pdo->prepare("INSERT INTO authors (name, email) VALUES (?, ?)");
    if ($stmt->execute([$data['name'], $data['email']])) {
        echo json_encode(['message' => 'Author created']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'db']);
    }
}

function updateAuthor($pdo, $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("UPDATE authors SET name = ?, email = ? WHERE id = ?");
    if ($stmt->execute([$data['name'], $data['email'], $id])) {
        echo json_encode(['message' => 'Author updated']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'db']);
    }
}

function deleteAuthor($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM authors WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo json_encode(['message' => 'Author deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'db']);
    }
}

// --------- POSTS CRUD ------------

function getAllPosts($pdo) {
    $stmt = $pdo->query("SELECT * FROM posts");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function getPostById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}

function createPost($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['title']) || !isset($data['content']) || !isset($data['author_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing fields']);
        return;
    }
    $stmt = $pdo->prepare("INSERT INTO posts (title, content, author_id) VALUES (?, ?, ?)");
    if ($stmt->execute([$data['title'], $data['content'], $data['author_id']])) {
        echo json_encode(['message' => 'Post created']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'db']);
    }
}

function updatePost($pdo, $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, author_id = ? WHERE id = ?");
    if ($stmt->execute([$data['title'], $data['content'], $data['author_id'], $id])) {
        echo json_encode(['message' => 'Post updated']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'db']);
    }
}

function deletePost($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo json_encode(['message' => 'Post deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'db']);
    }
}
