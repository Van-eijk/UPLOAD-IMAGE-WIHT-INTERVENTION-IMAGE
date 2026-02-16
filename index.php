<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERVENTION IMAGE</title>
</head>
<body>

<h2>Upload multiple (max 5)</h2>

<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="images[]" multiple required>
    <button type="submit">Uploader</button>
</form>
    
</body>
</html>