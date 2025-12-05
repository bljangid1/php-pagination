<?php
    include_once 'config.php';
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $select = mysqli_query($conn, "SELECT * FROM `emp` WHERE `id` = $id");
        $row = mysqli_fetch_assoc($select);
        if (isset($_POST['submit'])) {
            $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
            $email    = mysqli_real_escape_string($conn, $_POST['email']);
            $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
            $city     = mysqli_real_escape_string($conn, $_POST['city']);
            $optin = isset($_POST['optin']) ? 1 : 0;
            $sql = "UPDATE `emp` SET`fullname`='$fullname',`email`='$email',`phone`='$phone',`city`='$city',`optin`='$optin',`modified_at`=NOW() WHERE `id` = '$id'";
            $update = mysqli_query($conn, $sql);
            if ($update) {
                echo "<script>alert('Data Updated Successfully');
         window.location.href='display.php';
         </script>";
                // header("Location: display.php");
            } else {
                echo "<script>alert('Data Not Updated');
         window.location.href='display.php';
         </script>";
                // header("Location: display.php");
            }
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
    <input type="text" class="form-control" disabled hidden value="<?php echo $row['id'];?>">

    <label for="fulname" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo $row['fullname'];?>">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php echo $row['email'];?>">
  </div>
  <div class="mb-3">
      <label for="phone" class="form-label">Phone</label>
    <input type="text" class="form-control" name="phone" id="phone" value="<?php echo $row['phone'];?>">
  </div>

  <div class="mb-3">
      <label for="city" class="form-label">City</label>
       <select name="city" class="form-control">
                            <option value="">Select City</option>
                            <option value="Mumbai <?php echo ($row['city'] == 'Mumbai') ? 'selected' : ''?>">Mumbai</option>
                            <option value="Delhi" <?php echo ($row['city'] == 'Delhi' ? 'selected' : '')?>>Delhi</option>
                            <option value="Kolkata" <?php echo ($row['city'] == 'Kolkata' ? 'selected' : '')?>>Kolkata</option>
                            <option value ="Chennai" <?php echo ($row['city'] == 'Chennai' ? 'selected' : '')?>>Chennai</option>
                        </select>
</div>

  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" name="optin" id="exampleCheck1" <?php echo ($row['optin'] == 1 ? 'checked' : '')?>>
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary" name="submit">Submit</button>
</form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>