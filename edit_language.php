<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$languageId = (int) ($_GET["id"] ?? 0);

if ($languageId <= 0) {
    header("Location: languages.php");
    exit;
}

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

$stmt = $conn->prepare(
    "SELECT *
     FROM language
     WHERE language_id = ?"
);

$stmt->bind_param("i", $languageId);
$stmt->execute();

$language = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$language) {
    header("Location: languages.php");
    exit;
}

$error = "";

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
            UPDATE language
            SET
                english_name = ?,
                native_name = ?,
                iso_639_3 = ?,
                script = ?,
                text_direction = ?,
                language_family = ?,
                vitality_status = ?,
                estimated_speakers = ?,
                description = ?
            WHERE language_id = ?
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssssisi",
            $englishName,
            $nativeName,
            $isoCode,
            $script,
            $textDirection,
            $languageFamily,
            $vitalityStatus,
            $speakerValue,
            $description,
            $languageId
        );

        if ($stmt->execute()) {
            header(
                "Location: languages.php?success="
                . urlencode(
                    "Language updated successfully."
                )
            );
            exit;
        }

        if ($stmt->errno === 1062) {
            $error = "The language name or ISO code already exists.";
        } else {
            $error = "Unable to update language: "
                . $stmt->error;
        }

        $stmt->close();
    }

    $language = [
        "english_name" => $englishName,
        "native_name" => $nativeName,
        "iso_639_3" => $isoCode,
        "script" => $script,
        "text_direction" => $textDirection,
        "language_family" => $languageFamily,
        "vitality_status" => $vitalityStatus,
        "estimated_speakers" => $estimatedSpeakers,
        "description" => $description
    ];
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h3 class="page-title mb-0">
                Edit Language
            </h3>

            <small class="text-muted">
                Update the selected language record.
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
                            $language["english_name"]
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
                            $language["native_name"] ?? ""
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
                            $language["iso_639_3"] ?? ""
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
                        value="<?php
                        echo htmlspecialchars(
                            $language["script"] ?? ""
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
                                    $language["text_direction"]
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
                            $language["language_family"] ?? ""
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
                                    ($language["vitality_status"] ?? "")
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
                            $language["estimated_speakers"] ?? ""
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
                    $language["description"] ?? ""
                );
                ?></textarea>

            </div>

            <button
                type="submit"
                class="btn btn-dark"
            >
                Update Language
            </button>

        </form>

    </div>

</div>

<?php include("../includes/footer.php"); ?>