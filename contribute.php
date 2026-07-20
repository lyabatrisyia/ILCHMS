<?php
include("../includes/user_auth.php");
include("../config/database.php");

$user_id = (int) $_SESSION['user_id'];

$error = "";
$success = "";

$submissionTypes = [
    "Language",
    "Vocabulary",
    "Heritage"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submissionType = trim($_POST["submission_type"] ?? "");
    $submissionTitle = trim($_POST["submission_title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $regionLocation = trim($_POST["region_location"] ?? "");
    $additionalNotes = trim($_POST["additional_notes"] ?? "");

    if (
        !in_array(
            $submissionType,
            $submissionTypes,
            true
        )
    ) {
        $error = "Please select a valid submission type.";
    } elseif ($submissionTitle === "") {
        $error = "Please enter a submission title.";
    } elseif ($description === "") {
        $error = "Please provide a description.";
    } else {
        $sql = "
            INSERT INTO submission
            (
                user_id,
                submission_type,
                submission_title,
                description,
                region_location,
                additional_notes,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die(
                "Prepare failed: "
                . $conn->error
            );
        }

        $stmt->bind_param(
            "isssss",
            $user_id,
            $submissionType,
            $submissionTitle,
            $description,
            $regionLocation,
            $additionalNotes
        );

        if ($stmt->execute()) {
            $success = "Your contribution has been submitted for administrator review.";

            $_POST = [];
        } else {
            $error = "Submission failed: " . $stmt->error;
        }

        $stmt->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">
            Submit a Contribution
        </h3>

        <small class="text-muted">
            Contribute indigenous language or cultural heritage knowledge.
        </small>
    </div>

    <div class="table-card mt-4">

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
                    for="submission_type"
                    class="form-label"
                >
                    Submission Type
                </label>

                <select
                    id="submission_type"
                    name="submission_type"
                    class="form-select"
                    required
                >

                    <option value="">
                        Select submission type
                    </option>

                    <?php foreach ($submissionTypes as $type): ?>

                        <option
                            value="<?php echo $type; ?>"
                            <?php
                            if (
                                ($_POST["submission_type"] ?? "")
                                === $type
                            ) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php echo $type; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label
                    for="submission_title"
                    class="form-label"
                >
                    Submission Title
                </label>

                <input
                    type="text"
                    id="submission_title"
                    name="submission_title"
                    class="form-control"
                    maxlength="150"
                    value="<?php
                    echo htmlspecialchars(
                        $_POST["submission_title"] ?? ""
                    );
                    ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label
                    for="description"
                    class="form-label"
                >
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="6"
                    required
                ><?php
                echo htmlspecialchars(
                    $_POST["description"] ?? ""
                );
                ?></textarea>

                <small class="text-muted">
                    Include the meaning, background, usage, cultural importance
                    or other relevant information.
                </small>

            </div>

            <div class="mb-3">

                <label
                    for="region_location"
                    class="form-label"
                >
                    Region or Location
                </label>

                <input
                    type="text"
                    id="region_location"
                    name="region_location"
                    class="form-control"
                    maxlength="150"
                    value="<?php
                    echo htmlspecialchars(
                        $_POST["region_location"] ?? ""
                    );
                    ?>"
                >

            </div>

            <div class="mb-3">

                <label
                    for="additional_notes"
                    class="form-label"
                >
                    Additional Notes
                </label>

                <textarea
                    id="additional_notes"
                    name="additional_notes"
                    class="form-control"
                    rows="4"
                ><?php
                echo htmlspecialchars(
                    $_POST["additional_notes"] ?? ""
                );
                ?></textarea>

            </div>

            <button
                type="submit"
                class="btn btn-dark"
            >
                <i class="bi bi-upload"></i>
                Submit Contribution
            </button>

            <a
                href="my_submissions.php"
                class="btn btn-outline-secondary"
            >
                View My Submissions
            </a>

        </form>

    </div>

</div>

<?php include("../includes/footer.php"); ?>