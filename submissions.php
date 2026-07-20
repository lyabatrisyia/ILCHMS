<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$statusFilter = trim($_GET["status"] ?? "");

$validStatuses = [
    "Pending",
    "Approved",
    "Rejected"
];

$sql = "
    SELECT
        submission.submission_id,
        submission.submission_type,
        submission.submission_title,
        submission.description,
        submission.region_location,
        submission.status,
        submission.submission_date,
        submission.reviewed_at,
        users.full_name,
        users.email
    FROM submission
    INNER JOIN users
        ON submission.user_id = users.user_id
    WHERE 1 = 1
";

$types = "";
$parameters = [];

if (in_array($statusFilter, $validStatuses, true)) {
    $sql .= " AND submission.status = ?";
    $types .= "s";
    $parameters[] = $statusFilter;
}

$sql .= " ORDER BY submission.submission_date DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

if ($types !== "") {
    $stmt->bind_param($types, ...$parameters);
}

$stmt->execute();
$submissions = $stmt->get_result();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">
            Submission Management
        </h3>

        <small class="text-muted">
            Review contributions submitted by registered users.
        </small>
    </div>

    <div class="table-card mt-4">

        <form method="GET" class="row g-2 mb-4">

            <div class="col-md-9">

                <select
                    name="status"
                    class="form-select"
                >
                    <option value="">
                        All Submission Statuses
                    </option>

                    <?php foreach ($validStatuses as $status): ?>

                        <option
                            value="<?php echo $status; ?>"
                            <?php
                            if ($statusFilter === $status) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php echo $status; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-3">

                <button
                    type="submit"
                    class="btn btn-primary w-100"
                >
                    Filter
                </button>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-striped align-middle">

                <thead>
                    <tr>
                        <th>Contributor</th>
                        <th>Submission</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($submissions->num_rows > 0): ?>

                        <?php while ($row = $submissions->fetch_assoc()): ?>

                            <?php
                            $statusClass = "bg-warning text-dark";

                            if ($row["status"] === "Approved") {
                                $statusClass = "bg-success";
                            } elseif ($row["status"] === "Rejected") {
                                $statusClass = "bg-danger";
                            }
                            ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $row["full_name"]
                                        );
                                        ?>
                                    </strong>

                                    <div class="small text-muted">
                                        <?php
                                        echo htmlspecialchars(
                                            $row["email"]
                                        );
                                        ?>
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $row["submission_title"]
                                        );
                                        ?>
                                    </strong>

                                    <div class="small text-muted">
                                        <?php
                                        $shortDescription =
                                            strlen($row["description"]) > 100
                                            ? substr(
                                                $row["description"],
                                                0,
                                                100
                                            ) . "..."
                                            : $row["description"];

                                        echo htmlspecialchars(
                                            $shortDescription
                                        );
                                        ?>
                                    </div>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row["submission_type"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row["region_location"] ?: "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $row["submission_date"]
                                        )
                                    );
                                    ?>
                                </td>

                                <td>
                                    <span
                                        class="badge <?php
                                        echo $statusClass;
                                        ?>"
                                    >
                                        <?php
                                        echo htmlspecialchars(
                                            $row["status"]
                                        );
                                        ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="review_submission.php?id=<?php
                                        echo (int) $row["submission_id"];
                                        ?>"
                                        class="btn btn-sm btn-dark"
                                    >
                                        Review
                                    </a>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td
                                colspan="7"
                                class="text-center text-muted"
                            >
                                No submissions were found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
$stmt->close();
include("../includes/footer.php");
?>