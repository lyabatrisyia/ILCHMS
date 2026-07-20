<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$error = "";

$validStatuses = [
    "Active",
    "Inactive"
];

$languages = $conn->query(
    "SELECT
        language_id,
        english_name,
        native_name
     FROM language
     ORDER BY english_name ASC"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $languageId = (int) ($_POST["language_id"] ?? 0);
    $word = trim($_POST["word"] ?? "");
    $definition = trim($_POST["definition"] ?? "");
    $pronunciation = trim($_POST["pronunciation"] ?? "");
    $partOfSpeech = trim($_POST["part_of_speech"] ?? "");
    $exampleSentence = trim($_POST["example_sentence"] ?? "");
    $recordStatus = trim(
        $_POST["record_status"] ?? "Active"
    );

    if ($languageId <= 0) {

        $error = "Please select a language.";

    } elseif ($word === "") {

        $error = "Word is required.";

    } elseif ($definition === "") {

        $error = "Definition is required.";

    } elseif (
        !in_array(
            $recordStatus,
            $validStatuses,
            true
        )
    ) {

        $error = "Please select a valid record status.";

    } else {

        $checkStmt = $conn->prepare(
            "SELECT vocabulary_id
             FROM vocabulary
             WHERE language_id = ?
             AND word = ?
             LIMIT 1"
        );

        if (!$checkStmt) {

            $error = "Unable to validate the vocabulary record: "
                . $conn->error;

        } else {

            $checkStmt->bind_param(
                "is",
                $languageId,
                $word
            );

            $checkStmt->execute();

            $duplicateResult =
                $checkStmt->get_result();

            $duplicate =
                $duplicateResult->fetch_assoc();

            $checkStmt->close();

            if ($duplicate) {

                $error =
                    "This word already exists for the selected language.";

            } else {

                $stmt = $conn->prepare(
                    "INSERT INTO vocabulary
                    (
                        language_id,
                        word,
                        definition,
                        pronunciation,
                        part_of_speech,
                        example_sentence,
                        record_status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                if (!$stmt) {

                    $error = "Unable to prepare the vocabulary record: "
                        . $conn->error;

                } else {

                    $stmt->bind_param(
                        "issssss",
                        $languageId,
                        $word,
                        $definition,
                        $pronunciation,
                        $partOfSpeech,
                        $exampleSentence,
                        $recordStatus
                    );

                    if ($stmt->execute()) {

                        header(
                            "Location: vocabulary.php?success="
                            . urlencode(
                                "Vocabulary record added successfully."
                            )
                        );

                        exit;

                    } else {

                        $error =
                            "Unable to add the vocabulary record: "
                            . $stmt->error;

                    }

                    $stmt->close();
                }
            }
        }
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div
        class="topbar d-flex justify-content-between align-items-center"
    >

        <div>

            <h3 class="page-title mb-0">
                Add Vocabulary
            </h3>

            <small class="text-muted">
                Create a new vocabulary record for an indigenous language.
            </small>

        </div>

        <a
            href="vocabulary.php"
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

        <?php if ($languages->num_rows === 0): ?>

            <div class="alert alert-warning">

                No language records are available.

                <a href="add_language.php">
                    Add a language first.
                </a>

            </div>

        <?php else: ?>

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Language
                        </label>

                        <select
                            name="language_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Language
                            </option>

                            <?php
                            while (
                                $language =
                                $languages->fetch_assoc()
                            ):
                            ?>

                                <option
                                    value="<?php
                                    echo (int)
                                        $language["language_id"];
                                    ?>"
                                    <?php
                                    if (
                                        (int) (
                                            $_POST["language_id"]
                                            ?? 0
                                        )
                                        ===
                                        (int)
                                        $language["language_id"]
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $language["english_name"]
                                    );

                                    if (
                                        !empty(
                                            $language["native_name"]
                                        )
                                    ) {
                                        echo " ("
                                            . htmlspecialchars(
                                                $language[
                                                    "native_name"
                                                ]
                                            )
                                            . ")";
                                    }
                                    ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Word
                        </label>

                        <input
                            type="text"
                            name="word"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["word"] ?? ""
                            );
                            ?>"
                            required
                        >

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Definition
                    </label>

                    <textarea
                        name="definition"
                        class="form-control"
                        rows="4"
                        required
                    ><?php
                    echo htmlspecialchars(
                        $_POST["definition"] ?? ""
                    );
                    ?></textarea>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Pronunciation
                        </label>

                        <input
                            type="text"
                            name="pronunciation"
                            class="form-control"
                            placeholder="Example: /a-naʔ/"
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["pronunciation"] ?? ""
                            );
                            ?>"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Part of Speech
                        </label>

                        <input
                            type="text"
                            name="part_of_speech"
                            class="form-control"
                            placeholder="Example: Noun"
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["part_of_speech"] ?? ""
                            );
                            ?>"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Record Status
                        </label>

                        <select
                            name="record_status"
                            class="form-select"
                        >

                            <?php
                            foreach (
                                $validStatuses
                                as $status
                            ):
                            ?>

                                <option
                                    value="<?php
                                    echo htmlspecialchars($status);
                                    ?>"
                                    <?php
                                    if (
                                        (
                                            $_POST["record_status"]
                                            ?? "Active"
                                        )
                                        === $status
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php
                                    echo htmlspecialchars($status);
                                    ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Example Sentence
                    </label>

                    <textarea
                        name="example_sentence"
                        class="form-control"
                        rows="4"
                        placeholder="Enter an example of how the word is used."
                    ><?php
                    echo htmlspecialchars(
                        $_POST["example_sentence"] ?? ""
                    );
                    ?></textarea>

                </div>

                <button
                    type="submit"
                    class="btn btn-dark"
                >
                    Save Vocabulary
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

<?php include("../includes/footer.php"); ?>