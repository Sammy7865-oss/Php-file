

<?php

$name = "";
$email = "";
$phone = "";
$password = "";
$address = "";

$error = [];

if (isset($_POST['submit'])) {

    // Name Validation
    $name = trim($_POST['name']);

    if (empty($name)) {
        $error['name'] = "Name is required!";
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $error['name'] = "Name must contain only letters and spaces!";
    }

    // Email Validation
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error['email'] = "Email is required!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "Invalid email address!";
    }
    
    // Phone Validation
    $phone = trim($_POST['phone']);

    if (empty($phone)) {
        $error['phone'] = "Phone number is required!";
    }
    elseif (!preg_match("/^9[0-9]{9}$/", $phone)) {
        $error['phone'] = "Phone must start with 9 and contain 10 digits!";
    }

    // Password Validation
    $password = $_POST['password'];

    if (empty($password)) {
        $error['password'] = "Password is required!";
    }
    elseif (strlen($password) < 9) {
        $error['password'] = "Password must contain at least 9 characters!";
    }
    elseif (!preg_match("/[A-Z]/", $password)) {
        $error['password'] = "Password must contain one capital letter!";
    }
    elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
        $error['password'] = "Password must contain one special character!";
    }

    // Address Validation
    $address = trim($_POST['address']);

    if (empty($address)) {
        $error['address'] = "Address is required!";
    }

    // Success Message
    if (empty($error)) {
        echo "<h3 style='color:green;'>Registration Successful!</h3>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">

    Name:
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($name); ?>">

    <span style="color:red;">
        <?php echo $error['name'] ?? ''; ?>
    </span>
    <br><br>

    Email:
    <input type="text" name="email"
    value="<?php echo htmlspecialchars($email); ?>">

    <span style="color:red;">
        <?php echo $error['email'] ?? ''; ?>
    </span>
    <br><br>

    Phone Number:
    <input type="text" name="phone"
    value="<?php echo htmlspecialchars($phone); ?>">

    <span style="color:red;">
        <?php echo $error['phone'] ?? ''; ?>
    </span>
    <br><br>

    Password:
    <input type="password" name="password">

    <span style="color:red;">
        <?php echo $error['password'] ?? ''; ?>
    </span>
    <br><br>

    Address:
    <textarea name="address"><?php
        echo htmlspecialchars($address);
    ?></textarea>

    <span style="color:red;">
        <?php echo $error['address'] ?? ''; ?>
    </span>
    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

</body>
</html>
