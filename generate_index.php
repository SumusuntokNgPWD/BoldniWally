<?php
require_once "db.php";

$bucketCount = 256; // Number of hash buckets
$bookBuckets = [];

// Hash function
function hashKey(string $key, int $bucketCount): int {
    $sum = 0;
    $key = strtolower($key);
    for ($i = 0; $i < strlen($key); $i++) {
        $sum += ord($key[$i]);
    }
    return $sum % $bucketCount;
}

// Fetch all books from DB
$conn = DbConnection::connect();
$stmt = $conn->query("SELECT id, title, author, genre FROM books");
$books = $stmt->fetchAll();

// Hash books into buckets
foreach ($books as $book) {
    $bucketKey = hashKey($book['title'], $bucketCount);
    $bookBuckets[$bucketKey][] = $book;
}

// Sort each bucket by title
foreach ($bookBuckets as &$bucket) {
    usort($bucket, fn($a, $b) => strcmp($a['title'], $b['title']));
}

// Save to JSON file
file_put_contents("book_index.json", json_encode($bookBuckets));

echo "Index generated successfully!";
?>
