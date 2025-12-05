<?php
    include_once 'config.php';
    $limit = 3;
    if (isset($_GET['page'])) {
        $page = $_GET['page'];
    } else {
        $page = 1;
    }
    $offset = ($page - 1) * $limit;
    $select = mysqli_query($conn, "SELECT * FROM `emp` ORDER BY id DESC LIMIT {$offset}, {$limit}");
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
<div class="container">
    <div class="row">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                Data
            </div>
            <div class="card-body mt-5  ">
                <table class="table table-hover table-bordered text-center" style="">
                    <thead style="background-color:#000; color:#fff">
                        <tr>
                            <td>Sr No</td>
                            <td>Full Name</td>
                            <td>Email</td>
                            <td>Phone</td>
                            <td>City</td>
                            <td>Optin</td>
                            <td>Created At</td>
                            <td>Modified At</td>
                            <td>Action</td>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $sr = $offset + 1;
                        while ($row = mysqli_fetch_assoc($select)) {?>
                        <tr>
                            <td><?php echo $sr++ ?></td>
                            <td><?php echo $row['fullname']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo $row['city']; ?></td>
                            <td><?php echo $row['optin']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td><?php echo $row['modified_at']; ?></td>

                            <td>
                                <a href="update.php?id=<?php echo $row['id'];?>" class="btn btn-primary">Edit</a> &nbsp;&nbsp;
                                <a href="#" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>

                        <?php }?>
                    </tbody>

                </table>
                <?php
                    $sql = mysqli_query($conn, "SELECT * FROM `emp`");
                    if (mysqli_num_rows($sql) > 0) {
                        $total_records = mysqli_num_rows($sql);
                        $total_pages   = ceil($total_records / $limit);
                    ?>
                <div class="text-center">
 <nav aria-label="Page navigation example">
  <ul class="pagination">
    <li class="page-item">
      <a class="page-link <?php echo $page <= 1 ? 'disabled' : ''?>" href="display.php?page=<?php echo $page - 1?>" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>
   <?php for ($i = 1; $i <= $total_pages; $i++) {?>
    <li class="page-item<?php echo($i == $page) ? 'active' : '' ?> "><a class="page-link" href="display.php?page=<?php echo $i ?>"><?php echo $i; ?></a></li>
   <?php }?>
    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''?>">
      <a class="page-link " href="display.php?page=<?php echo $page + 1?>" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>
  </ul>
</nav>
<?php }?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
