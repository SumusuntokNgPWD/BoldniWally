<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Search</title>
<link rel="stylesheet" href="style.css">
<script src="app.js" defer></script>
</head>
<body>
<<div class="container">
    <h1>📚 Library Search</h1>
    <div class="search-box">
        <select id="type">
            <option>Title</option>
            <option>Author</option>
            <option>Genre</option>
            <option>Year</option>
        </select>
        <input id="query" type="text" placeholder="Enter search term">
        <button id="searchBtn">Search</button>
    </div>

    <div id="result"></div>
    <div id="stats" class="stats-below"></div>

    <!-- Modal -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="modalBody"></div>
        </div>
    </div>
</div>

<div id="stats" class="stats-below"></div>
</body>
</html>
