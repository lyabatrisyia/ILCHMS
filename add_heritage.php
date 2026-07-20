<?php
include("../includes/admin_auth.php");
include("../config/database.php");

$error = "";

$threatOptions = [
    "Not Threatened",
    "Vulnerable",
    "Endangered",
    "Critically Endangered",
    "Lost"
];

$languages = $conn->query(
    "SELECT
        language_id,
        english_name,
        native_name
     FROM language
     ORDER BY english_name ASC"
);

$vocabularyRecords = $conn->query(
    "SELECT
        vocabulary.vocabulary_id,
        vocabulary.word,
        language.english_name
     FROM vocabulary
     INNER JOIN language
        ON vocabulary.language_id = language.language_id
     WHERE vocabulary.record_status = 'Active'
     ORDER BY
        language.english_name ASC,
        vocabulary.word ASC"
);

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

        $conn->begin_transaction();

        try {

            $stmt = $conn->prepare(
                "INSERT INTO cultural_heritage
                (
                    common_name,
                    native_name,
                    heritage_type,
                    heritage_subtype,
                    community_of_origin,
                    origin_location,
                    historical_period,
                    description,
                    cultural_significance,
                    primary_language_id,
                    threat_level
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception(
                    "Prepare failed: "
                    . $conn->error
                );
            }

            $stmt->bind_param(
                "sssssssssis",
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
                $threatLevel
            );

            if (!$stmt->execute()) {
                throw new Exception(
                    $stmt->error
                );
            }

            $heritageId =
                $stmt->insert_id;

            $stmt->close();

            if (
                !empty(
                    $selectedVocabulary
                )
            ) {

                $linkStmt = $conn->prepare(
                    "INSERT INTO heritage_vocabulary
                    (
                        heritage_id,
                        vocabulary_id
                    )
                    VALUES (?, ?)"
                );

                if (!$linkStmt) {
                    throw new Exception(
                        "Unable to prepare vocabulary links: "
                        . $conn->error
                    );
                }

                foreach (
                    $selectedVocabulary
                    as $vocabularyId
                ) {

                    $linkStmt->bind_param(
                        "ii",
                        $heritageId,
                        $vocabularyId
                    );

                    if (
                        !$linkStmt->execute()
                    ) {
                        throw new Exception(
                            $linkStmt->error
                        );
                    }

                }

                $linkStmt->close();

            }

            $conn->commit();

            header(
                "Location: heritage.php?success="
                . urlencode(
                    "Cultural heritage record added successfully."
                )
            );

            exit;

        } catch (Throwable $exception) {

            $conn->rollback();

            $error =
                "Unable to add the cultural heritage record: "
                . $exception->getMessage();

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
                Add Cultural Heritage
            </h3>

            <small class="text-muted">
                Create a new cultural heritage record.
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
                                $_POST["common_name"] ?? ""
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
                                $_POST["heritage_type"] ?? ""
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
                            placeholder="Example: Ritual Performance"
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["heritage_subtype"] ?? ""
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
                                $_POST[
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
                                $_POST["origin_location"] ?? ""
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
                                $_POST["historical_period"] ?? ""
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
                                            $_POST[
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
                                    echo htmlspecialchars($option);
                                    ?>"
                                    <?php
                                    if (
                                        (
                                            $_POST["threat_level"]
                                            ?? ""
                                        )
                                        === $option
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >
                                    <?php
                                    echo htmlspecialchars($option);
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
                        $_POST["description"] ?? ""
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
                        $_POST[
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
                    $selectedVocabularyValues =
                        array_map(
                            "intval",
                            $_POST[
                                "vocabulary_ids"
                            ] ?? []
                        );
                    ?>

                    <select
                        name="vocabulary_ids[]"
                        class="form-select"
                        multiple
                        size="8"
                    >

                        <?php
                        if (
                            $vocabularyRecords
                            && $vocabularyRecords->num_rows > 0
                        ):
                        ?>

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
                                            $selectedVocabularyValues,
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

                        <?php endif; ?>

                    </select>

                    <div class="form-text">

                        Hold Ctrl on Windows or Command on Mac
                        to select multiple vocabulary records.

                    </div>

                </div>

                <button
                    type="submit"
                    class="btn btn-dark"
                >
                    Save Heritage
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

<?php include("../includes/footer.php"); ?>