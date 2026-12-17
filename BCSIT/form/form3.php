<html>
<head>
    <title>form</title>
</head>
<body>
    
    <form method="POST">
        <label for="num1">Enter first number:</label>
        <input type="number" id="num1" name="num1" required><br><br>
        <label for="num2">Enter second number:</label>
        <input type="number" id="num2" name="num2" required><br><br>
        <input type="submit" name="find_largest" value="Find Largest">
    </form>

    <?php
    if(isset($_POST['find_largest'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];

        if($num1 > $num2) {
            echo "The largest number is: " . $num1;
        } elseif($num2 > $num1) {
            echo "The largest number is: " . $num2;
        } else {
            echo "Both numbers are equal.";
        }
    }
    ?>
    <br><br>
</body>
</html>