<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>CKEditor Example</title>
  <!-- Include the CKEditor library -->
  <script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
</head>
<body>
  <!-- Form for creating and editing blog posts -->
  <form action="save.php" method="post">
    <!-- Create a textarea element that will be replaced by CKEditor -->
    <textarea name="content" id="content"></textarea>
    <br>
    <input type="submit" value="Save">
  </form>
  
  <!-- Initialize CKEditor on the textarea element -->
  <script>
    CKEDITOR.replace('content');
  </script>
</body>
</html>
