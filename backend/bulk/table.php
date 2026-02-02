<!-- Container Fluid-->
                <div class="container-fluid" id="container-wrapper">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800">Member List</h1>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="/admin/members/create">Create member</a></li>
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
                                                <th>ক্রম নং</th>
                                                <th>পদবি ও লিঙ্গ</th>
                                                <th>নাম</th>
                                                <th>পিতার নাম</th>
                                                <th>গ্রাম</th>
                                                <th>ডাকঘর</th>
                                                <th>উপজেলা</th>
                                                <th>এমএফএস নম্বর (বিকাশ)</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>ক্রম নং</th>
                                                <th>পদবি ও লিঙ্গ</th>
                                                <th>নাম</th>
                                                <th>পিতার নাম</th>
                                                <th>গ্রাম</th>
                                                <th>ডাকঘর</th>
                                                <th>উপজেলা</th>
                                                <th>এমএফএস নম্বর (বিকাশ)</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php foreach ($members as $key => $member): ?>
                                            <tr>
                                                <td><?php echo $key + 1; ?></td>
                                                <td><?php echo $member['desination_name'] . ' ' . $member['genders_name']; ?></td>
                                                <td><?php echo $member['full_name']; ?></td>
                                                <td><?php echo $member['father_name']; ?></td>
                                                <td><?php echo $member['village']; ?></td>
                                                <td><?php echo $member['post_office']; ?></td>
                                                <td><?php echo $member['upozilla']; ?></td>
                                                <td><?php echo $member['phone_number']; ?></td>
                                                <!-- <td>
                                                    <span class="badge badge-<?php echo $member['status'] == 1 ? 'success' : 'danger'; ?>"><?php echo $member['status'] == 1 ? 'Active' : 'Inactive'; ?></span>
                                                </td> -->
                                                <td>
                                                    <a href="<?php echo BASE_URL; ?>admin/members/edit?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-info"> <i class="fa fa-edit"></i></a>
                                                    <a href="<?php echo BASE_URL; ?>admin/members/delete?id=<?php echo (int) $member['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this data?');">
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