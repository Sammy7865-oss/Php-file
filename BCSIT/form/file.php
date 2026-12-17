<?php
$message = "";

if (isset($_POST['upload'])) {

    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
        $message = "Please choose a file.";

    } elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $message = "Upload failed. Error code: " . $_FILES['photo']['error'];

    } else {
        $fileName = $_FILES['photo']['name'];
        $fileSize = $_FILES['photo']['size'];
        $tmpName  = $_FILES['photo']['tmp_name'];

        $ext     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png"];

        if (!in_array($ext, $allowed, true)) {
            $message = "Only JPG, JPEG and PNG files are allowed.";

        } elseif ($fileSize > 2 * 1024 * 1024) {
            $message = "File must be smaller than 2 MB.";

        } else {
            if (!is_dir("uploads")) {
                mkdir("uploads", 0755);
            }

            $newName =rand(1000, 9999) . "." . $ext;

            if (move_uploaded_file($tmpName, "uploads/" . $newName)) {
                $message = "File uploaded successfully as " . $newName;
            } else {
                $message = "Could not save the file.";
            }
        }
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="photo">
    <input type="submit" name="upload" value="Upload">
</form>

<p><?php echo htmlspecialchars($message) ?></p>