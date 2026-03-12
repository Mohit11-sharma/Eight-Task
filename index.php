<?php
session_start();

// Agar session me errors aur old inputs hain to fetch karo
// if (isset($_SESSION['errors'])) {
//     $errors = $_SESSION['errors'];
// } else {
//     $errors = [];
// }

// maine short trick li
$errors = $_SESSION['errors'] ?? [];
$old_inputs = $_SESSION['old_inputs'] ?? [];

// yaha par maine Session clear kiya taaki reload par errors wapas na aaye html form par
unset($_SESSION['errors']);
unset($_SESSION['old_inputs']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Role Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .error{
      color: red;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center mb-4">Employee Role Management</h2>
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-lg">
        <div class="card-body">
          <form action="res.php" method="POST">
            <div class="row g-3">

              <div class="col-md-6">
                <label for="names" class="form-label">Name</label>
                <input type="text" class="form-control" id="names" name="names"  value="<?php echo ($old_inputs['name'] ?? ''); ?>">
                <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
              </div>

              <div class="col-md-6">
                <label for="mails" class="form-label">Email</label>
                <input type="email" class="form-control" id="mails" name="mails" value="<?php echo ($old_inputs['email'] ?? ''); ?>">
                <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
              </div>

              <div class="col-12">
                <label for="conts" class="form-label">Contact No.</label>
                <input type="tel" class="form-control" id="conts" name="conts" value="<?php echo ($old_inputs['contact'] ?? ''); ?>">
                <span class="error"><?php echo $errors['contact'] ?? ''; ?></span>
              </div>

              <div class="col-12">
                <label for="ids" class="form-label">Employee ID</label>
                <input type="text" class="form-control" id="ids" name="ids" value="<?php echo ($old_inputs['id'] ?? ''); ?>">
                <span class="error"><?php echo $errors['id'] ?? ''; ?></span>
              </div>

              <div class="col-12">
                <label for="exps" class="form-label">Experience</label>
                <input type="number" class="form-control" id="exps" name="exps" value="<?php echo($old_inputs['exp'] ?? ''); ?>">
                <span class="error"><?php echo $errors['exp'] ?? ''; ?></span>
              </div>

              <div class="col-12">
                <label class="form-label">Gender</label>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="genders" id="male" value="Male" checked>
                  <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="genders" id="female" value="Female">
                  <label class="form-check-label" for="female">Female</label>
                </div>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-primary w-100" name="sb">Submit</button>
              </div>

              <div class="col-12">
                <a href="myfetch.php" class="btn btn-secondary w-100">View All Employee Data</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
