<?php
if ($_SERVER['HTTP_HOST'] == "panicstudy.com") {
  die('Not in production server');
}

session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

?>

<br>
<br>
<br>
<br>
<br>
<br>


<div id="editor" style='width: 50%; height: 50%'></div>

  
<!-- Create a button that posts the content of #editor -->
<button id="submit">Submit</button>
<script>
  document.getElementById('submit').addEventListener('click', function() {
    var content = quill.root.innerHTML;
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'test2.php';
    var hiddenField = document.createElement('input');
    hiddenField.type = 'hidden';
    hiddenField.name = 'post_content';
    hiddenField.value = content;
    form.appendChild(hiddenField);
    document.body.appendChild(form);
    form.submit();
  });
</script>


<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script>
  var quill = new Quill('#editor', {
    modules: {
      toolbar: [
        [{
          header: [1, 2, false]
        }],
        ['bold', 'italic', 'underline'],
        ['image', 'code-block']
      ]
    },
    placeholder: 'Compose an epic...',
    theme: 'snow' // or 'bubble'
  });
</script>


<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>