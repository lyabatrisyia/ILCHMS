<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$adminId = (int) $_SESSION["user_id"];
$submissionId = (int) ($_GET["id"] ?? 0);

if ($submissionId <= 0) {
    header("Location: submissions.php");
    exit;
}

$error = "";
$success = "";

$sql = "
    SELECT
        submission.*,
        users.full_name,
        users.email
    FROM submission
    INNER JOIN users
        ON submission.user_id = users.user_id
    WHERE submission.submission_id = ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $submissionId);
$stmt->execute();

$result = $stmt->get_result();
$submission = $result->fetch_assoc();

$stmt->close();

if (!$submission) {
    header("Location: submissions.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $status = trim($_POST["status"] ?? "");
    $reviewNotes = trim($_POST["review_notes"] ?? "");

    $validStatuses = [
        "Pending",
        "Approved",
        "Rejected"
    ];

    if (!in_array($status, $validStatuses, true)) {
        $error = "Please select a valid review status.";
    } elseif (
        ($status === "Approved" || $status === "Rejected")
        && $reviewNotes === ""
    ) {
        $error = "Please provide review notes before completing the review.";
    } else {
        if ($status === "Pending") {
            $updateSql = "
                UPDATE submission
                SET
                    status = ?,
                    review_notes = ?,
                    reviewed_by = NULL,
                    reviewed_at = NULL
                WHERE submission_id = ?
            ";

            $updateStmt = $conn->prepare($updateSql);

            $updateStmt->bind_param(
                "ssi",
                $status,
                $reviewNotes,
                $submissionId
            );
        } else {
            $updateSql = "
                UPDATE submission
                SET
                    status = ?,
                    review_notes = ?,
                    reviewed_by = ?,
                    reviewed_at = NOW()
                WHERE submission_id = ?
            ";

            $updateStmt = $conn->prepare($updateSql);

            $updateStmt->bind_param(
                "ssii",
                $status,
                $reviewNotes,
                $adminId,
                $submissionId
            );
        }

        if ($updateStmt->execute()) {
            $success = "The submission review was updated successfully.";

            $submission["status"] = $status;
            $submission["review_notes"] = $reviewNotes;
            $submission["reviewed_by"] =
                $status === "Pending" ? null : $adminId;

            $submission["reviewed_at"] =
                $status === "Pending"
                ? null
                : date("Y-m-d H:i:s");
        } else {
            $error = "Unable to update submission: "
                . $updateStmt->error;
        }

        $updateStmt->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div
        class="topbar d-flex justify-content-between
               align-items-center"
    >

        <div>
            <h3 class="page-title mb-0">
                Review Submission
            </h3>

            <small class="text-muted">
                Evaluate the submitted contribution and record a decision.
            </small>
        </div>

        <a
            href="submissions.php"
            class="btn btn-outline-secondary"
        >
            Back to Submissions
        </a>

    </div>

    <div class="row g-4 mt-2">

        <div class="col-md-7">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h4>
                        <?php
                        echo htmlspecialchars(
                            $submission["submission_title"]
                        );
                        ?>
                    </h4>

                    <hr>

                    <p>
                        <strong>Submission Type:</strong>

                        <?php
                        echo htmlspecialchars(
                            $submission["submission_type"]
                        );
                        ?>
                    </p>

                    <p>
                        <strong>Contributor:</strong>

                        <?php
                        echo htmlspecialchars(
                            $submission["full_name"]
                        );
                        ?>
                    </p>

                    <p>
                        <strong>Contributor Email:</strong>

                        <?php
                        echo htmlspecialchars(
                            $submission["email"]
                        );
                        ?>
                    </p>

                    <p>
                        <strong>Region or Location:</strong>

                        <?php
                        echo htmlspecialchars(
                            $submission["region_location"] ?: "-"
                        );
                        ?>
                    </p>

                    <p>
                        <strong>Submission Date:</strong>

                        <?php
                        echo date(
                            "d M Y, h:i A",
                            strtotime(
                                $submission["submission_date"]
                            )
                        );
                        ?>
                    </p>

                    <p>
                        <strong>Description:</strong>
                    </p>

                    <div class="border rounded p-3 bg-light mb-3">
                        <?php
                        echo nl2br(
                            htmlspecialchars(
                                $submission["description"]
                            )
                        );
                        ?>
                    </div>

                    <p>
                        <strong>Additional Notes:</strong>
                    </p>

                    <div class="border rounded p-3 bg-light">
                        <?php
                        echo !empty(
                            $submission["additional_notes"]
                        )
                            ? nl2br(
                                htmlspecialchars(
                                    $submission["additional_notes"]
                                )
                            )
                            : "No additional notes provided.";
                        ?>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-5">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="mb-3">
                        Review Decision
                    </h5>

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>

                    <?php endif; ?>

                    <?php if ($success !== ""): ?>

                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label
                                for="status"
                                class="form-label"
                            >
                                Review Status
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="form-select"
                                required
                            >

                                <option
                                    value="Pending"
                                    <?php
                                    if (
                                        $submission["status"]
                                        === "Pending"
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >
                                    Pending
                                </option>

                                <option
                                    value="Approved"
                                    <?php
                                    if (
                                        $submission["status"]
                                        === "Approved"
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >
                                    Approved
                                </option>

                                <option
                                    value="Rejected"
                                    <?php
                                    if (
                                        $submission["status"]
                                        === "Rejected"
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >
                                    Rejected
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label
                                for="review_notes"
                                class="form-label"
                            >
                                Review Notes
                            </label>

                            <textarea
                                id="review_notes"
                                name="review_notes"
                                class="form-control"
                                rows="7"
                                placeholder="Explain the decision or provide feedback..."
                            ><?php
                            echo htmlspecialchars(
                                $submission["review_notes"] ?? ""
                            );
                            ?></textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-dark w-100"
                        >
                            Save Review Decision
                        </button>

                    </form>

                    <?php
                    if (
                        $submission["status"] === "Approved"
                    ):
                    ?>

                        <hr>

                        <p class="small text-muted">
                            The submission has been approved. The administrator
                            can now add it to the appropriate repository module.
                        </p>

                        <?php
                        if (
                            $submission["submission_type"]
                            === "Language"
                        ):
                        ?>

                            <a
                                href="add_language.php"
                                class="btn btn-success w-100"
                            >
                                Add to Language Repository
                            </a>

                        <?php
                        elseif (
                            $submission["submission_type"]
                            === "Vocabulary"
                        ):
                        ?>

                            <a
                                href="add_vocabulary.php"
                                class="btn btn-success w-100"
                            >
                                Add to Vocabulary Repository
                            </a>

                        <?php else: ?>

                            <a
                                href="add_heritage.php"
                                class="btn btn-success w-100"
                            >
                                Add to Heritage Repository
                            </a>

                        <?php endif; ?>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>