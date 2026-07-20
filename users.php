<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];

    $sql = "SELECT * FROM users
            WHERE full_name LIKE ?
            OR email LIKE ?
            OR role LIKE ?
            ORDER BY user_id DESC";

    $stmt = $conn->prepare($sql);
    $searchTerm = "%".$search."%";
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $users = $stmt->get_result();

}else{
    $users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">Manage Users</h3>
        <small class="text-muted">View registered users and manage user roles.</small>
    </div>

    <div class="table-card">

        <?php if(isset($_GET['updated'])){ ?>
            <div class="alert alert-success">User role updated successfully.</div>
        <?php } ?>

        <?php if(isset($_GET['deleted'])){ ?>
            <div class="alert alert-success">User deleted successfully.</div>
        <?php } ?>

        <?php if(isset($_GET['blocked'])){ ?>
            <div class="alert alert-warning">You cannot delete your own admin account.</div>
        <?php } ?>

        <form method="GET" class="row mb-4">

            <div class="col-md-10">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control"
                    placeholder="Search user by name, email or role..."
                    value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="col-md-2">
                <button class="btn btn-dark w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

        </form>

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered At</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if($users->num_rows > 0){ ?>

                <?php while($row = $users->fetch_assoc()){ ?>

                    <tr>
                        <td><?php echo $row['user_id']; ?></td>

                        <td>
                            <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                        </td>

                        <td><?php echo htmlspecialchars($row['email']); ?></td>

                        <td>
                            <?php if($row['role'] == "Admin"){ ?>
                                <span class="badge bg-dark">Admin</span>
                            <?php }else{ ?>
                                <span class="badge bg-success">User</span>
                            <?php } ?>
                        </td>

                        <td><?php echo $row['created_at']; ?></td>

                        <td>
                            <a 
                                href="edit_user.php?id=<?php echo $row['user_id']; ?>" 
                                class="btn btn-sm btn-warning">
                                Edit Role
                            </a>

                            <a 
                                href="delete_user.php?id=<?php echo $row['user_id']; ?>" 
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this user?');">
                                Delete
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            <?php }else{ ?>

                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No user records found.
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include("../includes/footer.php"); ?>