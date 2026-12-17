<!DOCTYPE html>
<html>
<body>

<?php
$name = "";
$gender = "";
$course = "";
$hobbies = [];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $hobbies = $_POST['hobbies'] ?? [];

    echo "Name: $name <br>";
    echo "Gender: $gender <br>";
    echo "Course: $course <br>";
    echo "Hobbies: ";

    foreach ($hobbies as $hobby) {
        echo $hobby . " ";
    }
}
?>

<form method="POST">

    Name: 
    <input type="text" name="name" value="<?php echo $name; ?>">
    <br><br>

    Gender:
    <input type="radio" name="gender" value="Male" <?php if($gender=="Male") echo "checked";echo "checked";  ?>> Male
    <input type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked";  echo "checked"; ?>> Female
    <br><br>

    Course:
    <select name="course">
        <option value="">Select Course</option>
        <option value="PHP" <?php if($course=="PHP") echo "selected"; ?>>PHP</option>
        <option value="Java" <?php if($course=="Java") echo "selected"; ?>>Java</option>
        <option value="Python" <?php if($course=="Python") echo "selected"; ?>>Python</option>
    </select>
    <br><br>

    Hobbies:<br>
    <input type="checkbox" name="hobbies[]" value="Reading" <?php if(in_array("Reading", $hobbies)) echo "checked"; ?>> Reading
    <input type="checkbox" name="hobbies[]" value="Music" <?php if(in_array("Music", $hobbies)) echo "checked"; ?>> Music
    <input type="checkbox" name="hobbies[]" value="Sports" <?php if(in_array("Sports", $hobbies)) echo "checked"; ?>> Sports
    <br><br>

    <input type="submit" name="submit" value="Submit">

</form>

</body>
</html>