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
                        <h1 class="h5 mb-0 text-gray-800">Blog List</h1>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="/admin/blog/create">Create Blog</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="/admin/dashboard">Back</a></li>
                        </ol>
                    </div>


                    <!-- Row -->
                    <div class="row">
                        <!-- Datatables -->
                        <div class="col-lg-12">
                            <div class="card mb-4">
                                <div class="table-responsive p-3">
                                    <?php if (! empty($_SESSION['success'])): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?php echo $_SESSION['success'] ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <?php unset($_SESSION['success']); ?>
                                    <?php endif; ?>

                                    <table class="table align-items-center table-flush" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Sl</th>
                                                <th>Title</th>
                                                <th>Category</th>
                                                <th>Image</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Title</th>
                                                <th>Category</th>
                                                <th>Image</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php foreach ($blogs as $key => $blog): ?>
                                            <tr>
                                                <td><?php echo $key + 1; ?></td>
                                                <td><?php echo $blog['title']; ?></td>
                                                <td><?php echo $blog['category_name'] ?? 'N/A' ?></td>

                                                <td><img src="<?php echo BASE_URL . $blog['featured_image']; ?>" alt="<?php echo $blog['title']; ?>" width="150" height="80"></td>
                                                <td>
                                                    <span class="badge badge-<?php echo $blog['status'] == 1 ? 'success' : 'danger'; ?>"><?php echo $blog['status'] == 1 ? 'Active' : 'Inactive'; ?></span>
                                                </td>
                                                <td>
                                                    <a href="<?php echo BASE_URL; ?>admin/blog/edit?id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-info"> <i class="fa fa-edit"></i></a>
                                                    <a href="<?php echo BASE_URL; ?>admin/blog/delete?id=<?php echo (int) $blog['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this data?');">
                                                        <i class="fa fa-trash-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!---Container Fluid-->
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