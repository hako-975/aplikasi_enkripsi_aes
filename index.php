<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>AES File Encrypt</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-sm mx-auto" style="max-width:480px">
    <div class="card-body">
      <h4 class="text-center mb-4">🔐 AES File Encrypt</h4>

      <form action="encrypt.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <input type="file" class="form-control" name="file" required>
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>
        <button class="btn btn-primary w-100">Encrypt</button>
      </form>

      <hr>

      <form action="decrypt.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <input type="file" class="form-control" name="file" required>
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>
        <button class="btn btn-success w-100">Decrypt</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
