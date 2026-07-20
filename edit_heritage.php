<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$heritageId = (int) ($_GET["id"] ?? 0);

if ($heritageId <= 0) {
    header("Location: heritage.php");
    exit;
}

$error = "";

$threatOptions = [
    "Not Threatened",
    "Vulnerable",
    "Endangered",
    "Critically Endangered",
    "Lost"
];

/*
|--------------------------------------------------------------------------
| Retrieve Existing Heritage Record
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT *
     FROM cultural_heritage
     WHERE heritage_id = ?
     LIMIT 1"
);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "i",
    $heritageId
);

$stmt->execute();

$heritage =
    $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$heritage) {
    header(
        "Location: heritage.php?success="
        . urlencode(
            "The selected cultural heritage record was not found."
        )
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Retrieve Existing Vocabulary Links
|--------------------------------------------------------------------------
*/

$selectedVocabulary = [];

$linkStmt = $conn->prepare(
    "SELECT vocabulary_id
     FROM heritage_vocabulary
     WHERE heritage_id = ?"
);

if (!$linkStmt) {
    die("Prepare failed: " . $conn->error);
}

$linkStmt->bind_param(
    "i",
    $heritageId
);

$linkStmt->execute();

$linkResult =
    $linkStmt->get_result();

while ($linkRow = $linkResult->fetch_assoc()) {
    $selectedVocabulary[] =
        (int) $linkRow["vocabulary_id"];
}

$linkStmt->close();

/*
|--------------------------------------------------------------------------
| Process Update Form
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $commonName = trim(
        $_POST["common_name"] ?? ""
    );

    $nativeName = trim(
        $_POST["native_name"] ?? ""
    );

    $heritageType = trim(
        $_POST["heritage_type"] ?? ""
    );

    $heritageSubtype = trim(
        $_POST["heritage_subtype"] ?? ""
    );

    $communityOfOrigin = trim(
        $_POST["community_of_origin"] ?? ""
    );

    $originLocation = trim(
        $_POST["origin_location"] ?? ""
    );

    $historicalPeriod = trim(
        $_POST["historical_period"] ?? ""
    );

    $description = trim(
        $_POST["description"] ?? ""
    );

    $culturalSignificance = trim(
        $_POST["cultural_significance"] ?? ""
    );

    $primaryLanguageId = (int) (
        $_POST["primary_language_id"] ?? 0
    );

    $threatLevel = trim(
        $_POST["threat_level"] ?? ""
    );

    $selectedVocabulary =
        $_POST["vocabulary_ids"] ?? [];

    $selectedVocabulary = array_values(
        array_unique(
            array_filter(
                array_map(
                    "intval",
                    $selectedVocabulary
                ),
                function ($vocabularyId) {
                    return $vocabularyId > 0;
                }
            )
        )
    );

    if ($commonName === "") {

        $error =
            "Common name is required.";

    } elseif ($heritageType === "") {

        $error =
            "Heritage type is required.";

    } elseif ($primaryLanguageId <= 0) {

        $error =
            "Please select a primary language.";

    } elseif (
        $threatLevel !== ""
        && !in_array(
            $threatLevel,
            $threatOptions,
            true
        )
    ) {

        $error =
            "Please select a valid threat level.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | Confirm Selected Language Exists
        |--------------------------------------------------------------------------
        */

        $languageCheck = $conn->prepare(
            "SELECT language_id
             FROM language
             WHERE language_id = ?
             LIMIT 1"
        );

        if (!$languageCheck) {

            $error =
                "Unable to validate the selected language: "
                . $conn->error;

        } else {

            $languageCheck->bind_param(
                "i",
                $primaryLanguageId
            );

            $languageCheck->execute();

            $languageExists =
                $languageCheck
                    ->get_result()
                    ->fetch_assoc();

            $languageCheck->close();

            if (!$languageExists) {

                $error =
                    "The selected primary language does not exist.";

            }
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Selected Vocabulary Records
        |--------------------------------------------------------------------------
        */

        if (
            $error === ""
            && !empty($selectedVocabulary)
        ) {

            $placeholders = implode(
                ",",
                array_fill(
                    0,
                    count($selectedVocabulary),
                    "?"
                )
            );

            $vocabularyTypes = str_repeat(
                "i",
                count($selectedVocabulary)
            );

            $vocabularyCheck = $conn->prepare(
                "SELECT vocabulary_id
                 FROM vocabulary
                 WHERE vocabulary_id IN ($placeholders)"
            );

            if (!$vocabularyCheck) {

                $error =
                    "Unable to validate the selected vocabulary records: "
                    . $conn->error;

            } else {

                $vocabularyCheck->bind_param(
                    $vocabularyTypes,
                    ...$selectedVocabulary
                );

                $vocabularyCheck->execute();

                $validVocabularyResult =
                    $vocabularyCheck->get_result();

                $validVocabularyIds = [];

                while (
                    $validVocabulary =
                    $validVocabularyResult->fetch_assoc()
                ) {
                    $validVocabularyIds[] =
                        (int) $validVocabulary[
                            "vocabulary_id"
                        ];
                }

                $vocabularyCheck->close();

                sort($validVocabularyIds);

                $submittedVocabularyIds =
                    $selectedVocabulary;

                sort($submittedVocabularyIds);

                if (
                    $validVocabularyIds
                    !== $submittedVocabularyIds
                ) {

                    $error =
                        "One or more selected vocabulary records are invalid.";

                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Heritage Record and Vocabulary Links
        |--------------------------------------------------------------------------
        */

        if ($error === "") {

            $conn->begin_transaction();

            try {

                $updateStmt = $conn->prepare(
                    "UPDATE cultural_heritage
                     SET
                        common_name = ?,
                        native_name = ?,
                        heritage_type = ?,
                        heritage_subtype = ?,
                        community_of_origin = ?,
                        origin_location = ?,
                        historical_period = ?,
                        description = ?,
                        cultural_significance = ?,
                        primary_language_id = ?,
                        threat_level = ?
                     WHERE heritage_id = ?"
                );

                if (!$updateStmt) {
                    throw new Exception(
                        "Unable to prepare the heritage update: "
                        . $conn->error
                    );
                }

                $updateStmt->bind_param(
                    "sssssssssisi",
                    $commonName,
                    $nativeName,
                    $heritageType,
                    $heritageSubtype,
                    $communityOfOrigin,
                    $originLocation,
                    $historicalPeriod,
                    $description,
                    $culturalSignificance,
                    $primaryLanguageId,
                    $threatLevel,
                    $heritageId
                );

                if (!$updateStmt->execute()) {
                    throw new Exception(
                        "Unable to update the heritage record: "
                        . $updateStmt->error
                    );
                }

                $updateStmt->close();

                /*
                |--------------------------------------------------------------------------
                | Remove Existing Vocabulary Links
                |--------------------------------------------------------------------------
                */

                $deleteLinksStmt = $conn->prepare(
                    "DELETE FROM heritage_vocabulary
                     WHERE heritage_id = ?"
                );

                if (!$deleteLinksStmt) {
                    throw new Exception(
                        "Unable to prepare vocabulary link removal: "
                        . $conn->error
                    );
                }

                $deleteLinksStmt->bind_param(
                    "i",
                    $heritageId
                );

                if (!$deleteLinksStmt->execute()) {
                    throw new Exception(
                        "Unable to remove existing vocabulary links: "
                        . $deleteLinksStmt->error
                    );
                }

                $deleteLinksStmt->close();

                /*
                |--------------------------------------------------------------------------
                | Insert Updated Vocabulary Links
                |--------------------------------------------------------------------------
                */

                if (!empty($selectedVocabulary)) {

                    $insertLinkStmt = $conn->prepare(
                        "INSERT INTO heritage_vocabulary
                        (
                            heritage_id,
                            vocabulary_id
                        )
                        VALUES (?, ?)"
                    );

                    if (!$insertLinkStmt) {
                        throw new Exception(
                            "Unable to prepare vocabulary links: "
                            . $conn->error
                        );
                    }

                    foreach (
                        $selectedVocabulary
                        as $vocabularyId
                    ) {

                        $insertLinkStmt->bind_param(
                            "ii",
                            $heritageId,
                            $vocabularyId
                        );

                        if (!$insertLinkStmt->execute()) {
                            throw new Exception(
                                "Unable to save a vocabulary link: "
                                . $insertLinkStmt->error
                            );
                        }
                    }

                    $insertLinkStmt->close();
                }

                $conn->commit();

                header(
                    "Location: heritage.php?success="
                    . urlencode(
                        "Cultural heritage record updated successfully."
                    )
                );

                exit;

            } catch (Throwable $exception) {

                $conn->rollback();

                $error =
                    "Unable to update the cultural heritage record: "
                    . $exception->getMessage();
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Keep Submitted Values After Validation Error
    |--------------------------------------------------------------------------
    */

    $heritage = [
        "heritage_id" => $heritageId,
        "common_name" => $commonName,
        "native_name" => $nativeName,
        "heritage_type" => $heritageType,
        "heritage_subtype" => $heritageSubtype,
        "community_of_origin" => $communityOfOrigin,
        "origin_location" => $originLocation,
        "historical_period" => $historicalPeriod,
        "description" => $description,
        "cultural_significance" => $culturalSignificance,
        "primary_language_id" => $primaryLanguageId,
        "threat_level" => $threatLevel
    ];
}

/*
|--------------------------------------------------------------------------
| Retrieve Language Records
|--------------------------------------------------------------------------
*/

$languages = $conn->query(
    "SELECT
        language_id,
        english_name,
        native_name
     FROM language
     ORDER BY english_name ASC"
);

if (!$languages) {
    die(
        "Unable to retrieve language records: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Retrieve Active Vocabulary Records
|--------------------------------------------------------------------------
*/

$vocabularyRecords = $conn->query(
    "SELECT
        vocabulary.vocabulary_id,
        vocabulary.word,
        vocabulary.definition,
        language.english_name
     FROM vocabulary
     INNER JOIN language
        ON vocabulary.language_id = language.language_id
     WHERE vocabulary.record_status = 'Active'
     ORDER BY
        language.english_name ASC,
        vocabulary.word ASC"
);

if (!$vocabularyRecords) {
    die(
        "Unable to retrieve vocabulary records: "
        . $conn->error
    );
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
                Edit Cultural Heritage
            </h3>

            <small class="text-muted">
                Update the selected cultural heritage record.
            </small>

        </div>

        <a
            href="heritage.php"
            class="btn btn-outline-secondary"
        >
            Back
        </a>

    </div>

    <div class="table-card mt-4">

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">

                <?php
                echo htmlspecialchars($error);
                ?>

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
                            Common Name
                        </label>

                        <input
                            type="text"
                            name="common_name"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $heritage["common_name"] ?? ""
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
                                $heritage["native_name"] ?? ""
                            );
                            ?>"
                        >

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Heritage Type
                        </label>

                        <input
                            type="text"
                            name="heritage_type"
                            class="form-control"
                            placeholder="Example: Traditional Dance"
                            value="<?php
                            echo htmlspecialchars(
                                $heritage["heritage_type"] ?? ""
                            );
                            ?>"
                            required
                        >

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Heritage Subtype
                        </label>

                        <input
                            type="text"
                            name="heritage_subtype"
                            class="form-control"
                            placeholder="Example: Ceremonial Dance"
                            value="<?php
                            echo htmlspecialchars(
                                $heritage["heritage_subtype"] ?? ""
                            );
                            ?>"
                        >

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Community of Origin
                        </label>

                        <input
                            type="text"
                            name="community_of_origin"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $heritage[
                                    "community_of_origin"
                                ] ?? ""
                            );
                            ?>"
                        >

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Origin Location
                        </label>

                        <input
                            type="text"
                            name="origin_location"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $heritage[
                                    "origin_location"
                                ] ?? ""
                            );
                            ?>"
                        >

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Historical Period
                        </label>

                        <input
                            type="text"
                            name="historical_period"
                            class="form-control"
                            placeholder="Example: Pre-colonial era"
                            value="<?php
                            echo htmlspecialchars(
                                $heritage[
                                    "historical_period"
                                ] ?? ""
                            );
                            ?>"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Primary Language
                        </label>

                        <select
                            name="primary_language_id"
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
                                            $heritage[
                                                "primary_language_id"
                                            ] ?? 0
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

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Threat Level
                        </label>

                        <select
                            name="threat_level"
                            class="form-select"
                        >

                            <option value="">
                                Not Assessed
                            </option>

                            <?php
                            foreach (
                                $threatOptions
                                as $option
                            ):
                            ?>

                                <option
                                    value="<?php
                                    echo htmlspecialchars(
                                        $option
                                    );
                                    ?>"
                                    <?php
                                    if (
                                        (
                                            $heritage[
                                                "threat_level"
                                            ] ?? ""
                                        )
                                        === $option
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $option
                                    );
                                    ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="5"
                    ><?php
                    echo htmlspecialchars(
                        $heritage["description"] ?? ""
                    );
                    ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Cultural Significance
                    </label>

                    <textarea
                        name="cultural_significance"
                        class="form-control"
                        rows="5"
                    ><?php
                    echo htmlspecialchars(
                        $heritage[
                            "cultural_significance"
                        ] ?? ""
                    );
                    ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Related Vocabulary
                    </label>

                    <?php
                    if (
                        $vocabularyRecords->num_rows > 0
                    ):
                    ?>

                        <select
                            name="vocabulary_ids[]"
                            class="form-select"
                            multiple
                            size="10"
                        >

                            <?php
                            while (
                                $vocabulary =
                                $vocabularyRecords
                                    ->fetch_assoc()
                            ):
                            ?>

                                <option
                                    value="<?php
                                    echo (int)
                                        $vocabulary[
                                            "vocabulary_id"
                                        ];
                                    ?>"
                                    <?php
                                    if (
                                        in_array(
                                            (int)
                                            $vocabulary[
                                                "vocabulary_id"
                                            ],
                                            $selectedVocabulary,
                                            true
                                        )
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $vocabulary[
                                            "english_name"
                                        ]
                                        . " — "
                                        . $vocabulary["word"]
                                    );
                                    ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                        <div class="form-text">

                            Hold Ctrl on Windows or Command on Mac
                            to select or remove multiple vocabulary
                            records.

                        </div>

                    <?php else: ?>

                        <div class="alert alert-info mb-0">

                            No active vocabulary records are currently
                            available. You may still update the heritage
                            record without linking vocabulary.

                        </div>

                    <?php endif; ?>

                </div>

                <button
                    type="submit"
                    class="btn btn-dark"
                >
                    Update Heritage
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

<?php include("../includes/footer.php"); ?>