<?php
if(!isset($_SESSION['userlogin'])){
    header("Location: /admin/login");
    exit;
}else{ 
  $user = $_SESSION['userlogin']; // retrieve user from session
  if ($user['roles'] !== 'admin') {
                         http_response_code(403);
                          require_once __DIR__ . '/../includes/403.php';
                          exit;
}}

?>

<?php require_once __DIR__ . '/../includes/head.php';?>


<?php
    $stmt = $pdo->prepare("SELECT * FROM payments ORDER BY name asc");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM desinations ORDER BY id asc");
    $stmt->execute();
    $desinations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM genders ORDER BY gender asc");
    $stmt->execute();
    $genders = $stmt->fetchAll(PDO::FETCH_ASSOC);


     // get existing data
    $id = $_GET['id'] ?? null;

    // get categories
    $stmt = $pdo->prepare('SELECT * FROM members ORDER BY full_name ASC');
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare('SELECT * FROM members WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);


    $designationMap = [];

foreach ($designations as $d) {
    $designationMap[$d['id']] = $d['name'];
}
$post['designation_name'] = $designationMap[$post['degination_id']] ?? 'Unknown';

    echo "<pre>";
    
    var_dump($post);
    echo "</pre>";
    // die();


    if (! $post) {
    die('Post not found');
    }

    // Default values
    $fullname = $fname = $village = $post_office  = $upozilla = $mobile = '';
    $category_id    = null;
    $featured_image = null;
    // Session user_id (if exists)
    $updated_by = $_SESSION['user_id'] ?? 1;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname       = trim($_POST['fullName']);
        $fname          = trim($_POST['fName']);
        $village        = trim($_POST['village']);
        $post_office    = trim($_POST['post_office']);
        $upozilla       = trim($_POST['upozilla']);
        $phone_number         = trim($_POST['mobile']);
        $updated_at     = date('Y-m-d H:i:s');
    

    // ===== INSERT QUERY =====
    $stmt = $pdo->prepare("
        UPDATE members SET
        full_name = ?, father_name = ?, village = ?, post_office = ?, upozilla = ?, phone_number = ?, updated_at = ? WHERE id = ?"
    );

    $stmt->execute([
        $fullname,
        $fname,
        $village,
        $post_office,
        $upozilla,
        $phone_number,
        $updated_at,
        $id
        
    ]);

    $_SESSION['success'] = "Member updated successfully!";
    header("Location: /admin/members");
    exit();
    };

?>
 <!DOCTYPE html>
<html lang="en">
  <!-- head -->
<?php require_once __DIR__ . '/../includes/head.php';?>
<!-- body -->
<body id="page-top">
  <div id="wrapper">
    <!-- sidebar -->
   <?php require_once __DIR__ . '/../includes/sidebar.php';?>
   <!-- main -->
   <!-- sidebar -->
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- topbar -->
        <?php require_once __DIR__ . '/../includes/topbar.php';?>  
        <!-- topbar -->

        <!-- Container Fluid-->
                <div class="container-fluid" id="container-wrapper">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800">Create Member</h1>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="/admin/blog">Blog List</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="/admin/dashboard">Back</a></li>
                        </ol>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Form Basic -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <?php if (! empty($_SESSION['success'])): ?>
                                                <div class="alert alert-success alert-dismissible fade show col-lg-12" role="alert">
                                                    <?php echo $_SESSION['success'] ?>
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
            
                                                <?php unset($_SESSION['success']); ?>
                                                <?php endif; ?>
                                    <form method="POST" autocomplete="off" enctype="multipart/form-data" novalidate>

                                    <div class="row">
                                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                            <label for="fullName">Full Name</label>
                                            <input type="text" class="form-control" value="<?php echo $post['full_name'] ?>" name="fullName" id="fullName" required>
                                        </div>

                                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                            <label for="fName">Father Name</label>
                                            <input type="text" value="<?php echo $post['father_name'] ?>" class="form-control" name="fName" id="fName" required>
                                        </div>
                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="village">Village</label>
                                            <input type="text" class="form-control" value="<?php echo $post['village'] ?>" name="village" id="village" required>
                                        </div>
                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="postOffice">Post Office</label>
                                            <input type="text" class="form-control" value="<?php echo $post['post_office'] ?>" name="post_office" id="postOffice" required>
                                        </div>
                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="upozilla">Upozilla or Thana</label>
                                            <input type="text" class="form-control" value="<?php echo $post['upozilla'] ?>" name="upozilla" id="upozilla" required>
                                        </div>
                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="mobile">Mobile or MFS Number</label>
                                            <input type="text" class="form-control" value="<?php echo $post['phone_number'] ?>" name="mobile" id="mobile" required>
                                        </div>
                                        

                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="category_id"> Select MFS type</label>
                                            <select name="category_id" id="category_id" class="form-control" required>
                                                <option value="<?php echo $post['mfs_type'] ?>"><?php echo $post['mfs_type'] ?></option>
                                                <?php foreach ($payments as $payment): ?>
                                                <option value="<?php echo $payment['name'] ?>" ><?php echo $payment['name'] ?></option>
                                                <?php endforeach?>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="desinations">Select desinations</label>
                                            <select name="desinations" id="desinations" class="form-control" required>
                                                <option value="<?php echo $post['degination_id'] ?>"><?php echo $post['designation_name']; ?></option>
                                                <?php foreach ($desinations as $desination): ?>
                                                <option value="<?php echo $desination['id'] ?>"><?php echo $desination['name'] ?></option>
                                                <?php endforeach?>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                            <label for="gender">Select Gender</label>
                                            <select name="gender" id="gender" class="form-control" required>
                                                <option value="<?php echo $post['gender'] ?>"><?php echo $post['gender'] ?></option>
                                                <?php foreach ($genders as $gender): ?>
                                                <option value="<?php echo $gender['id'] ?>"><?php echo $gender['gender'] ?></option>
                                                <?php endforeach?>
                                            </select>
                                        </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Update Member</button>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!---Container Fluid-->
      </div>
      <!-- Footer -->
      <?php require_once __DIR__ . '/../includes/footer.php';?>
      <!-- Footer -->
    </div>
  </div>

  <!-- Scroll to top -->
  <?php require_once __DIR__ . '/../includes/topscroll.php';?>

  <?php require_once __DIR__ . '/../includes/js.php';?>
</body>

</html>