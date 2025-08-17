<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>📚 Book Library</h1>

    <input type="text" id="searchBox" placeholder="Search by Title, Author, or Genre..." onkeyup="searchBooks()">

    <table id="booksTable">
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Author</th><th>Genre</th>
                <th>Year</th><th>Copies</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM Books ORDER BY Title ASC");
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['BookID']."</td>";
            echo "<td>".$row['Title']."</td>";
            echo "<td>".$row['Author']."</td>";
            echo "<td>".$row['Genre']."</td>";
            echo "<td>".$row['YearPublished']."</td>";
            echo "<td>".$row['CopiesAvailable']."</td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
    <script src="script.js"></script>
</body>
</html>
