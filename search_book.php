<?php 
include('../config/db.php'); 
session_start();

$key = "";
if(isset($_GET['key'])) {
    $key = mysqli_real_escape_string($conn, $_GET['key']);
}

$sql = "SELECT * FROM books 
        WHERE title LIKE '%$key%' 
           OR author LIKE '%$key%' 
           OR isbn LIKE '%$key%' 
        ORDER BY added_date DESC";

$res = mysqli_query($conn,$sql);

echo "<table class='table'>
        <tr>
          <th>Cover</th>
          <th>Title</th>
          <th>Author</th>
          <th>ISBN</th>
          <th>Available</th>";

if($_SESSION['role']=='admin') {
    echo "<th>Actions</th>";
}

echo "</tr>";

while($b = mysqli_fetch_assoc($res)){
  echo "<tr>";

  echo "<td>";
  if($b['available'] > 0){
      echo "<img src='../assets/img/placeholder.png' width='60'>";
  } else {
      echo "-";
  }
  echo "</td>";

  echo "<td>".htmlspecialchars($b['title'])."</td>";
  echo "<td>".htmlspecialchars($b['author'])."</td>";
  echo "<td>".htmlspecialchars($b['isbn'])."</td>";
  echo "<td>".intval($b['available'])."</td>";

  if($_SESSION['role']=='admin'){
      echo "<td>
              <a class='btn btn-sm btn-outline-primary' href='../pages/edit_book.php?id={$b['book_id']}'>Edit</a>
              <a class='btn btn-sm btn-outline-danger' 
                 href='../actions/delete_book.php?id={$b['book_id']}' 
                 onclick=\"return confirm('Delete?')\">Delete</a>
            </td>";
  }

  echo "</tr>";
}

echo "</table>";
