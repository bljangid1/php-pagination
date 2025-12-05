<?php
    include_once 'config.php';
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
        $email    = mysqli_real_escape_string($conn, $_POST['email']);
        $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
        $city     = mysqli_real_escape_string($conn, $_POST['city']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $optin = isset($_POST['optin']) ? 1 : 0;
        $query = "INSERT INTO `emp` (`fullname`, `email`, `phone`, `city`, `password`, `optin`, `modified_at`)
              VALUES ('$fullname', '$email', '$phone', '$city', '$password', $optin, NOW())";
        $insert = mysqli_query($conn, $query);
        if ($insert) {
            echo "<script>alert('Data Inserted Successfully');</script>";
            header("Location: display.php");
        } else {
            echo "<script>alert('Data Not Inserted: " . mysqli_error($conn) . "');</script>";
        }
    }
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container" style="justify-content:center">
        <div class="card shadow" style="width:50%">
            <div class="card-header bg-dark text-white text-center" style="">
                Form
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
    <label for="fulname" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="fullname" name="fullname">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
      <label for="phone" class="form-label">Phone</label>
    <input type="number" class="form-control" name="phone" id="phone">
  </div>

  <div class="mb-3">
      <label for="city" class="form-label">City</label>
       <select name="city" class="form-control">
                            <option value="">Select City</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Kolkata">Kolkata</option>
                            <option value="Chennai">Chennai</option>
                        </select>
</div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" name="password" id="exampleInputPassword1">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" name="optin" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
