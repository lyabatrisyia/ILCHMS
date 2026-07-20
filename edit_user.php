<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$error = "";

if(!isset($_GET['id'])){
    header("Location: users.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: users.php");
    exit();
}

$user = $result->fetch_assoc();

if(isset($_POST['update_user'])){

    $role = $_POST['role'];

    $sql = "UPDATE users SET role=? WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $role, $id);

    if($stmt->execute()){
        header("Location: users.php?updated=1");
        exit();
    }else{
        $error = "Failed to update user role.";
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">Edit User Role</h3>
        <small class="text-muted">Change user access level.</small>
    </div>

    <div class="table-card">

        <?php if($error != ""){ ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input 
                    type="text" 
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['full_name']); ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input 
                    type="email" 
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['email']); ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="User" <?php if($user['role']=="User") echo "selected"; ?>>User</option>
                    <option value="Admin" <?php if($user['role']=="Admin") echo "selected"; ?>>Admin</option>
                </select>
            </div>

            <button name="update_user" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Role
            </button>

            <a href="users.php" class="btn btn-secondary">Back</a>

        </form>

    </div>

</div>

<?php include("../includes/footer.php"); ?>