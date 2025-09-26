<?php
session_start();
require_once "classes/Admin.php";
require_once "adminguard.php";

$admin = new Admin();
$deets = $admin->fetch_admin_details($_SESSION['adminonline']);
$users = $admin->count_all_users();
$clients = $admin->count_clients_users();
$handymen = $admin->count_handymen_users();

// Handle delete service request
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    if ($admin->delete_service($delete_id)) {
        $_SESSION['success'] = "Service deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete service.";
    }
    header("Location: edit_services.php");
    exit;
}

// Handle form submission for updating a service
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_service'])) {
    $id = $_POST['id_services'];
    $name = $_POST['services_name'];
    $desc = $_POST['service_desc'];
    $amt = $_POST['service_amt'];

    // Handle image upload if provided
    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {
        $target_dir = "uploads/services/";
        $image_name = basename($_FILES["service_image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["service_image"]["tmp_name"], $target_file);
    } else {
        // Keep old image if no new one uploaded
        $old_service = $admin->get_service_by_id($id);
        $image_name = $old_service['service_image'];
    }

    $updated = $admin->update_service($id, $name, $image_name, $desc, $amt);

    if ($updated) {
        $_SESSION['success'] = "Service updated successfully!";
        header("Location: edit_services.php");
        exit;
    } else {
        $_SESSION['error'] = "Failed to update service.";
    }
}

// If editing a specific service
$service_to_edit = null;
if (isset($_GET['edit_id'])) {
    $service_to_edit = $admin->get_service_by_id($_GET['edit_id']);
}

// Fetch all services for listing
$services = $admin->get_all_services();
?>

<?php require_once "partials/header.php"; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Column -->
        <div class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="sidebar-sticky pt-3">
                <h5 class="sidebar-heading px-3 mb-3">Admin Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active" href="admindashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="all_registered_users.php"><i class="bi bi-people me-2"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="services_insert.php"><i class="bi bi-tools me-2"></i> Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="edit_services.php"><i class="bi bi-person-workspace me-2"></i> Edit Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="all_bookings.php"><i class="bi bi-calendar-check me-2"></i> Bookings</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-cash-coin me-2"></i> Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-graph-up me-2"></i> Analytics</a></li> -->
                    <li class="nav-item mt-3"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content Column -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            <div class="container-fluid mt-5 pt-3">
                <div class="row mb-4">
                    <div class="col-12">
                        <h2>Dashboard Overview</h2>
                        <p class="text-muted">Welcome back <span><?= htmlspecialchars($deets['admin_fname'] . " " . $deets['admin_lname']); ?></span>! Here's your platform summary.</p>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Total Users</h6>
                                    <h3><?= $users ?></h3>
                                </div>
                                <i class="bi bi-people fs-3 text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Clients</h6>
                                    <h3><?= $clients ?></h3>
                                </div>
                                <i class="bi bi-tools fs-3 text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Handymen</h6>
                                    <h3><?= $handymen ?></h3>
                                </div>
                                <i class="bi bi-person-workspace fs-3 text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Bookings</h6>
                                    <h3>642</h3>
                                </div>
                                <i class="bi bi-calendar-check fs-3 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container mt-5">
                    <h2>Edit Services</h2>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <?php if ($service_to_edit): ?>
                        <form method="POST" enctype="multipart/form-data" class="mb-5">
                            <input type="hidden" name="id_services" value="<?= htmlspecialchars($service_to_edit['id_services']); ?>">
                            <div class="mb-3">
                                <label for="services_name" class="form-label">Service Name</label>
                                <input type="text" class="form-control" id="services_name" name="services_name" value="<?= htmlspecialchars($service_to_edit['services_name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="service_image" class="form-label">Service Image</label>
                                <input type="file" class="form-control" id="service_image" name="service_image">
                                <small>Current image: <?= htmlspecialchars($service_to_edit['service_image']); ?></small><br>
                                <img src="uploads/services/<?= htmlspecialchars($service_to_edit['service_image']); ?>" alt="Service Image" width="100">
                            </div>
                            <div class="mb-3">
                                <label for="service_desc" class="form-label">Description</label>
                                <textarea class="form-control" id="service_desc" name="service_desc" rows="3" required><?= htmlspecialchars($service_to_edit['service_desc']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="service_amt" class="form-label">Amount</label>
                                <input type="number" step="0.01" class="form-control" id="service_amt" name="service_amt" value="<?= htmlspecialchars($service_to_edit['service_amt']); ?>" required>
                            </div>
                            <button type="submit" name="update_service" class="btn btn-primary">Update Service</button>
                            <a href="edit_services.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    <?php endif; ?>

                    <h3>All Services</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?= htmlspecialchars($service['services_name']); ?></td>
                                <td>
                                    <img src="uploads/services/<?= htmlspecialchars($service['service_image']); ?>" alt="" width="80">
                                </td>
                                <td><?= htmlspecialchars($service['service_desc']); ?></td>
                                <td><?= htmlspecialchars($service['service_amt']); ?></td>
                                <td>
                                    <a href="?edit_id=<?= $service['id_services']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <button 
                                        class="btn btn-sm btn-danger delete-service-btn" 
                                        data-id="<?= $service['id_services']; ?>">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.delete-service-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        var serviceId = this.getAttribute('data-id');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "edit_services.php?delete_id=" + serviceId;
            }
        });
    });
});
</script>

<?php require_once "partials/footer.php"; ?>
