<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upload File PDF</title>
</head>
<body>
  <h2>Form Upload PDF</h2>
  <form action="upload.php" method="post" enctype="multipart/form-data">
    <label>Pilih file PDF:</label><br><br>
    <input type="file" name="filepdf" accept="application/pdf" required><br><br>
    <input type="submit" name="submit" value="Upload">
  </form>
</body>
</html>