<?php include('database.php'); ?>


<div class="form-card">
    <div class="form-header"></div>
    <div class="form-body">
        <div class="status-message">Connected successfully</div>
<form method="post" action="">
   First Name: <input type="text" name="first_name" required><br><br>
    Last Name: <input type="text" name="last_name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    Phone Number: <input type="text" name="phone_number" required><br><br>
    License Number: <input type="text" name="license_number" required><br><br>
    <input type="submit" name="submit" value="Save">
</form>

<?php
if (isset($_POST['submit'])) {
    // Collect form data
    $first_name  = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $license_number = $_POST['license_number'];

    
    $sql = "INSERT INTO veterinarian (first_name, last_name, email, phone_number, license_number)
            VALUES ('$first_name', '$last_name', '$email', '$phone_number', '$license_number')";

    // Execute query
    if (mysqli_query($conn, $sql)) {
        header("Location:veterinarian.php?status=success");
        exit();
        $msg = "✅ Veterinarian added successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?> 
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f6f9fc;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .form-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        width: 360px;
        padding: 30px 25px;
        position: relative;
    }

    .form-header {
        background-color: #09d1b6ff;
        height: 6px;
        width: 100%;
        border-radius: 12px 12px 0 0;
        position: absolute;
        top: 0;
        left: 0;
    }

    .form-body {
        margin-top: 20px;
    }

    .status-message {
        color: #28a745;
        text-align: center;
        font-weight: 600;
        margin-bottom: 10px;
    }

    h3 {
        margin: 0;
        color: #333;
        font-size: 18px;
        font-weight: 600;
        text-align: left;
    }

    p {
        color: #777;
        font-size: 13px;
        margin: 5px 0 20px;
        text-align: left;
    }

    label {
        display: block;
        color: #333;
        font-weight: 500;
        font-size: 14px;
        margin-bottom: 5px;
    }

    label span {
        color: red;
    }

    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    input:focus {
        border-color: #00bfa6;
        box-shadow: 0 0 5px rgba(0,191,166,0.3);
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #ff6b35;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background-color: #ff845a;
    }
</style>

<?php
if (isset($msg)) {
    echo "<p>$msg</p>";
}
?>



 
