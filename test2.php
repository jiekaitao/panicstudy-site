<!DOCTYPE html>
<html>

<head>
  <style>
    #profile-picture-preview {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      overflow: hidden;
      margin: 20px auto;
      position: relative;
    }

    #profile-picture-preview img {
      width: 100%;
      height: auto;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    #upload-button {
      display: block;
      margin: 20px auto;
    }

    #crop-button {
      display: block;
      margin: 20px auto;
    }

    #overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 2;
      display: none;
    }

    #crop-area {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 200px;
      height: 200px;
      border-radius: 50%;
      border: 2px dashed #fff;
      z-index: 3;
    }
  </style>
</head>

<body>
  <div id="profile-picture-preview">
    <img id="preview-img" src="#" alt="Profile Picture Preview">
  </div>
  <input type="file" id="upload-button" onchange="previewImage()">
  <input type="button" id="crop-button" value="Crop Image" onclick="cropImage()" style="display:none;">
  <div id="overlay">
    <div id="crop-area"></div>
  </div>

  <script>
    let x, y, w, h;

    function previewImage() {
      const uploadButton = document.getElementById("upload-button");
      const preview = document.getElementById("preview-img");
      const overlay = document.getElementById("overlay");
      const cropButton = document.getElementById("crop-button");
      const cropArea = document.getElementById("crop-area");

      const reader = new FileReader();
      reader.onload = function() {
        preview.src = reader.result;
        overlay.style.display = "block";
        cropButton.style.display = "block";

        cropArea.addEventListener("mousedown", startCrop);
      };
      reader.readAsDataURL(uploadButton.files[0]);
    }

    function startCrop(event) {
      x = event.clientX - event.target.offsetLeft;
      y = event.clientY - event.target.offsetTop;

      window.addEventListener("mousemove", duringCrop);
      window.addEventListener("mouseup", endCrop);
    }

    function duringCrop(event) {
      w = event.clientX - x;
      h = event.clientY - y;

      cropArea.style.width = w + "px";
      cropArea.style.height = h + "px";
    }

    function endCrop() {
      window.removeEventListener("mousemove", duringCrop);
      window.removeEventListener("mouseup", endCrop);
    }

    function cropImage() {
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");
      const img = document.getElementById("preview-img");
      const profilePicturePreview = document.getElementById("profile-picture-preview");

      canvas.width = 200;
      canvas.height = 200;

      ctx.drawImage(img, x, y, w, h, 0, 0, 200, 200);

      profilePicturePreview.innerHTML = "";
      profilePicturePreview.appendChild(canvas);

      document.getElementById("overlay").style.display = "none";
      document.getElementById("crop-button").style.display = "none";
    }
  </script>
</body>

</html>