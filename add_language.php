<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$error = "";

$vitalityOptions = [
    "Safe",
    "Vulnerable",
    "Definitely Endangered",
    "Severely Endangered",
    "Critically Endangered",
    "Extinct"
];

$directionOptions = [
    "LTR",
    "RTL"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $englishName = trim($_POST["english_name"] ?? "");
    $nativeName = trim($_POST["native_name"] ?? "");
    $isoCode = trim($_POST["iso_639_3"] ?? "");
    $script = trim($_POST["script"] ?? "");
    $textDirection = trim($_POST["text_direction"] ?? "LTR");
    $languageFamily = trim($_POST["language_family"] ?? "");
    $vitalityStatus = trim($_POST["vitality_status"] ?? "");
    $estimatedSpeakers =
        trim($_POST["estimated_speakers"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($englishName === "") {
        $error = "English language name is required.";
    } elseif (
        !in_array(
            $textDirection,
            $directionOptions,
            true
        )
    ) {
        $error = "Please select a valid text direction.";
    } elseif (
        $vitalityStatus !== ""
        && !in_array(
            $vitalityStatus,
            $vitalityOptions,
            true
        )
    ) {
        $error = "Please select a valid vitality status.";
    } elseif (
        $estimatedSpeakers !== ""
        && (
            !ctype_digit($estimatedSpeakers)
            || (int) $estimatedSpeakers < 0
        )
    ) {
        $error = "Estimated speakers must be a valid positive number.";
    } else {
        $speakerValue =
            $estimatedSpeakers === ""
            ? null
            : (int) $estimatedSpeakers;

        $sql = "
            INSERT INTO language
            (
                english_name,
                native_name,
                iso_639_3,
                script,
                text_direction,
                language_family,
                vitality_status,
                estimated_speakers,
                description
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
            "sssssssis",
            $englishName,
            $nativeName,
            $isoCode,
            $script,
            $textDirection,
            $languageFamily,
            $vitalityStatus,
            $speakerValue,
            $description
        );

        if ($stmt->execute()) {
            header(
                "Location: languages.php?success="
                . urlencode(
                    "Language added successfully."
                )
            );
            exit;
        }

        if ($stmt->errno === 1062) {
            $error = "The language name or ISO code already exists.";
        } else {
            $error = "Unable to add language: "
                . $stmt->error;
        }

        $stmt->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h3 class="page-title mb-0">
                Add Language
            </h3>

            <small class="text-muted">
                Create a new indigenous language record.
            </small>
        </div>

        <a
            href="languages.php"
            class="btn btn-outline-secondary"
        >
            Back
        </a>

    </div>

    <div class="table-card mt-4">

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        English Name
                    </label>

                    <input
                        type="text"
                        name="english_name"
                        class="form-control"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["english_name"] ?? ""
                        );
                        ?>"
                        required
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Native Name
                    </label>

                    <input
                        type="text"
                        name="native_name"
                        class="form-control"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["native_name"] ?? ""
                        );
                        ?>"
                    >

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        ISO 639-3 Code
                    </label>

                    <input
                        type="text"
                        name="iso_639_3"
                        class="form-control"
                        maxlength="3"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["iso_639_3"] ?? ""
                        );
                        ?>"
                    >

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Writing Script
                    </label>

                    <input
                        type="text"
                        name="script"
                        class="form-control"
                        placeholder="Example: Latin"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["script"] ?? ""
                        );
                        ?>"
                    >

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Text Direction
                    </label>

                    <select
                        name="text_direction"
                        class="form-select"
                    >

                        <?php foreach ($directionOptions as $direction): ?>

                            <option
                                value="<?php echo $direction; ?>"
                                <?php
                                if (
                                    ($_POST["text_direction"] ?? "LTR")
                                    === $direction
                                ) {
                                    echo "selected";
                                }
                                ?>
                            >
                                <?php echo $direction; ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Language Family
                    </label>

                    <input
                        type="text"
                        name="language_family"
                        class="form-control"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["language_family"] ?? ""
                        );
                        ?>"
                    >

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Vitality Status
                    </label>

                    <select
                        name="vitality_status"
                        class="form-select"
                    >

                        <option value="">
                            Not Assessed
                        </option>

                        <?php foreach ($vitalityOptions as $status): ?>

                            <option
                                value="<?php echo $status; ?>"
                                <?php
                                if (
                                    ($_POST["vitality_status"] ?? "")
                                    === $status
                                ) {
                                    echo "selected";
                                }
                                ?>
                            >
                                <?php echo $status; ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Estimated Speakers
                    </label>

                    <input
                        type="number"
                        name="estimated_speakers"
                        class="form-control"
                        min="0"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["estimated_speakers"] ?? ""
                        );
                        ?>"
                    >

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Description
                </label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="6"
                ><?php
                echo htmlspecialchars(
                    $_POST["description"] ?? ""
                );
                ?></textarea>

            </div>

            <button
                type="submit"
                class="btn btn-dark"
            >
                Save Language
            </button>

        </form>

    </div>

</div>

<?php include("../includes/footer.php"); ?>