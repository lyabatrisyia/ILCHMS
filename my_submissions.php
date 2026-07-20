<?php
include("../includes/user_auth.php");
include("../config/database.php");

$user_id = (int) $_SESSION['user_id'];

$statusFilter = trim($_GET["status"] ?? "");

$validStatuses = [
    "Pending",
    "Approved",
    "Rejected"
];

$sql = "
    SELECT
        submission_id,
        submission_type,
        submission_title,
        description,
        region_location,
        additional_notes,
        status,
        submission_date,
        review_notes,
        reviewed_at
    FROM submission
    WHERE user_id = ?
";

$types = "i";
$parameters = [$user_id];

if (
    in_array(
        $statusFilter,
        $validStatuses,
        true
    )
) {
    $sql .= " AND status = ?";

    $types .= "s";
    $parameters[] = $statusFilter;
}

$sql .= " ORDER BY submission_date DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die(
        "Prepare failed: "
        . $conn->error
    );
}

$stmt->bind_param(
    $types,
    ...$parameters
);

$stmt->execute();
$submissions = $stmt->get_result();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div
        class="topbar d-flex
               justify-content-between
               align-items-center"
    >

        <div>
            <h3 class="page-title mb-0">
                My Submissions
            </h3>

            <small class="text-muted">
                Monitor the review status of your contributions.
            </small>
        </div>

        <a
            href="contribute.php"
            class="btn btn-dark"
        >
            <i class="bi bi-plus-circle"></i>
            New Contribution
        </a>

    </div>

    <div class="table-card mt-4">

        <form
            method="GET"
            class="row g-2 mb-4"
        >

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
                        <th>Title</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Review Details</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($submissions->num_rows > 0): ?>

                        <?php
                        while (
                            $row = $submissions->fetch_assoc()
                        ):
                        ?>

                            <?php
                            $statusClass = "bg-warning text-dark";

                            if ($row["status"] === "Approved") {
                                $statusClass = "bg-success";
                            } elseif (
                                $row["status"] === "Rejected"
                            ) {
                                $statusClass = "bg-danger";
                            }
                            ?>

                            <tr>

                                <td>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $row["submission_title"]
                                        );
                                        ?>
                                    </strong>

                                    <div class="small text-muted mt-1">
                                        <?php
                                        echo nl2br(
                                            htmlspecialchars(
                                                $row["description"]
                                            )
                                        );
                                        ?>
                                    </div>

                                    <?php
                                    if (
                                        !empty(
                                            $row["additional_notes"]
                                        )
                                    ):
                                    ?>

                                        <div class="small mt-2">

                                            <strong>
                                                Additional notes:
                                            </strong>

                                            <?php
                                            echo nl2br(
                                                htmlspecialchars(
                                                    $row[
                                                        "additional_notes"
                                                    ]
                                                )
                                            );
                                            ?>

                                        </div>

                                    <?php endif; ?>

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
                                        $row["region_location"]
                                            ?: "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y, h:i A",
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

                                    <?php
                                    if (
                                        !empty(
                                            $row["review_notes"]
                                        )
                                    ):
                                    ?>

                                        <div>
                                            <?php
                                            echo nl2br(
                                                htmlspecialchars(
                                                    $row[
                                                        "review_notes"
                                                    ]
                                                )
                                            );
                                            ?>
                                        </div>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            No review notes yet.
                                        </span>

                                    <?php endif; ?>

                                    <?php
                                    if (
                                        !empty(
                                            $row["reviewed_at"]
                                        )
                                    ):
                                    ?>

                                        <div class="small text-muted mt-1">
                                            Reviewed:
                                            <?php
                                            echo date(
                                                "d M Y, h:i A",
                                                strtotime(
                                                    $row["reviewed_at"]
                                                )
                                            );
                                            ?>
                                        </div>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="6"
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