<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Phone Number:
    <input type="text" name="phone" required>
    <br><br>

    Address:
    <textarea name="address" required></textarea>
    <br><br>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male

    <input type="radio" name="gender" value="Female"> Female

    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Hobbies:
    <input type="checkbox" name="hobbies[]" value="Music"> Music

    <input type="checkbox" name="hobbies[]" value="Sports"> Sports

    <input type="checkbox" name="hobbies[]" value="Reading"> Reading

    <input type="checkbox" name="hobbies[]" value="Travel"> Travel
    <br><br>

    Favourite Bike:
    <select name="bike" required>
        <option value="">Select Bike</option>
        <option value="Pulsar">Pulsar</option>
        <option value="Apache">Apache</option>
        <option value="KTM">KTM</option>
        <option value="Royal Enfield">Royal Enfield</option>
        <option value="Yamaha">Yamaha</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php

if(isset($_POST['submit']))
{
    // Get form data
    $name = trim($_POST['name']);
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = trim($_POST['address']);
    $gender = $_POST['gender'];
    $hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];
    $bike = $_POST['bike'];

    $errors = [];

    // Name validation
    if(empty($name))
    {
        $errors[] = "Name cannot be empty.";
    }

    // Email validation
    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $errors[] = "Invalid email address.";
    }

    // Password validation
    if(strlen($password) <= 8 || !preg_match('/[^a-zA-Z0-9]/', $password))
    {
        $errors[] = "Password must be longer than 8 characters and contain at least one special character.";
    }

    // Phone validation
    if(!preg_match('/^[0-9]{10}$/', $phone))
    {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }

    // Address validation
    if(empty($address))
    {
        $errors[] = "Address cannot be empty.";
    }

    // Gender validation
    if(empty($gender))
    {
        $errors[] = "Please select your gender.";
    }

    // Bike validation
    if(empty($bike))
    {
        $errors[] = "Please select your favourite bike.";
    }

    // Display errors or success message
    if(count($errors) > 0)
    {
        foreach($errors as $error)
        {
            echo "<p style='color:red;'>$error</p>";
        }
    }
    else
    {
        echo "<h3>Registration Successful!</h3>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Phone: " . htmlspecialchars($phone) . "<br>";
        echo "Address: " . htmlspecialchars($address) . "<br>";
        echo "Gender: " . htmlspecialchars($gender) . "<br>";
        echo "Hobbies: " . htmlspecialchars(implode(", ", $hobbies)) . "<br>";
        echo "Favourite Bike: " . htmlspecialchars($bike) . "<br>";
    }
}

?>

</body>
</html>