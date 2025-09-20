<?php
include('database.php'); // MUST end with semicolon

$sql = "SELECT * FROM vaccine";
$query = mysqli_query($conn, $sql);


if (mysqli_num_rows($query) > 0) {
    echo "<h1>Vaccine table </h1>";
    echo "<table border='1'>";
    echo "<tr><th>Vaccine ID</th><th>Vaccine Name</th><th>Expiration Date</th><th>Description</th></tr>";

    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>".$row["vaccine_id"]."</td>";
        echo "<td>".$row["vaccine_name"]."</td>";
        echo "<td>".$row["expiration_date"]."</td>";
        echo "<td>".$row["description"]."</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No results found.<br>";
}

$sql = "SELECT * FROM veterinarian";
$query = mysqli_query($conn, $sql);

if (mysqli_num_rows($query) > 0) {
    echo "<h1>Veterinarian table </h1>";
    echo "<table border='1'>";
    echo "<tr><th>Vet ID</th><th>FIRST Name</th><th>LAST NAME</th><th>EMAIL</th><th>PHONE NUMBER</th><th>LICENSE NUMBER</th></tr>";

    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>".$row["vet_id"]."</td>";
        echo "<td>".$row["first_name"]."</td>";
        echo "<td>".$row["last_name"]."</td>";
        echo "<td>".$row["email"]."</td>";
        echo "<td>".$row["phone_number"]."</td>";
        echo "<td>".$row["license_number"]."</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No results found.";
}
mysqli_close($conn);
echo "
<style>
 
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        text-align: center;
    }
    h1 {
        color: #333;
    }
    table {
        border-collapse: collapse;
        width: 80%;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-left: auto;
        margin-right: auto;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color: #4CAF50;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
        
</style>
";
?>