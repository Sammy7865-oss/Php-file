<!-- <Doctype html>
<head>
    <title>Form</title>
</head>
<body>
    <form method="POST">
        <label for="name">Name:</label>
        <input type="text" id="St_name" name="name" value="<?php echo $name; ?>" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" required><br><br>
        <input type="submit"  value="Submit">
    </form>
     <!-- <?php
     $name ="";
     $email ="";

    if(isset($_POST['name'])) {
        $name = htmlspecialchars($_POST['name']); // Use htmlspecialchars to prevent XSS attacks
         $email = htmlspecialchars($_POST['email']);
    }
    ?>
    <?php
    if(isset($_POST['name'])) {
        echo "Name: " . $name . "<br>";
        echo "Email: " . $email . "<br>";
    }
   ?>  -->

</body>
</html> -->


<Doctype html>
<head>
    <title>sum</title>
</head>
<body>
<form method="POST">
    <label for="num1">Number 1:</label>
    <input type="number" id="num1" name="num1" required><br><br>
    <label for="num2">Number 2:</label>
    <input type="number" id="num2" name="num2" required><br><br>
    <input type="submit" name="calculate" value="calculate">
</form>
<?php
if(isset($_POST['calculate'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    echo $num1+$num2;
}
?>
</body>
</html>

//write a program multilication table given by user
// write a program to find largest among two number input user