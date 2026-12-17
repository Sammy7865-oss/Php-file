<html>
<head>
    <title>Multiplication Table</title>
</head>
<body>
    // write a program multilication table given by user

    <form method="POST">
        <label for="number">Enter a number:</label>
        <input type="number" id="number" name="number" required><br><br>
        <input type="submit" name="generate" value="Generate Table">
    </form>
    <?php
    if(isset($_POST['generate'])) { 
        
        $number = $_POST['number'];
        echo "<h2>Multiplication Table of $number</h2>";
        for($i = 1; $i <= 10; $i++) {
            echo "$number x $i = " . ($number * $i) . "<br>";
        }
    }   
    ?>
    <br><br>
</body>
</html>