<?php
include("../includes/user_auth.php");
include("../config/database.php");

$search = trim($_GET['search'] ?? '');
$languageId = (int) ($_GET['language_id'] ?? 0);

$sql = "
    SELECT
        vocabulary.*,
        language.english_name
    FROM vocabulary
    INNER JOIN language
        ON vocabulary.language_id = language.language_id
    WHERE vocabulary.record_status = 'Active'
";

$types = "";
$parameters = [];

if ($search !== '') {
    $keyword = "%{$search}%";

    $sql .= "
        AND (
            vocabulary.word LIKE ?
            OR vocabulary.definition LIKE ?
            OR vocabulary.part_of_speech LIKE ?
            OR language.english_name LIKE ?
        )
    ";

    $types .= "ssss";

    $parameters[] = $keyword;
    $parameters[] = $keyword;
    $parameters[] = $keyword;
    $parameters[] = $keyword;
}

if ($languageId > 0) {
    $sql .= " AND vocabulary.language_id = ?";

    $types .= "i";
    $parameters[] = $languageId;
}

$sql .= " ORDER BY vocabulary.word ASC";

$stmt = $conn->prepare($sql);

if ($types !== '') {
    $stmt->bind_param($types, ...$parameters);
}

$stmt->execute();
$vocabulary = $stmt->get_result();

$languages = $conn->query(
    "SELECT language_id, english_name
     FROM language
     ORDER BY english_name ASC"
);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">Explore Vocabulary</h3>

        <small class="text-muted">
            Search words, definitions and pronunciation information.
        </small>
    </div>

    <div class="table-card mt-4">

        <form method="GET" class="row g-2 mb-4">

            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search word, definition or language..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>

            <div class="col-md-4">

                <select name="language_id" class="form-select">

                    <option value="0">All Languages</option>

                    <?php while ($language = $languages->fetch_assoc()): ?>

                        <option
                            value="<?php
                            echo (int) $language['language_id'];
                            ?>"
                            <?php
                            if (
                                $languageId
                                === (int) $language['language_id']
                            ) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php
                            echo htmlspecialchars(
                                $language['english_name']
                            );
                            ?>
                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100">
                    Filter
                </button>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-striped align-middle">

                <thead>
                    <tr>
                        <th>Word</th>
                        <th>Definition</th>
                        <th>Language</th>
                        <th>Part of Speech</th>
                        <th>Pronunciation</th>
                        <th>Example Sentence</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($vocabulary->num_rows > 0): ?>

                        <?php while ($row = $vocabulary->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $row['word']
                                        );
                                        ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row['definition']
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row['english_name']
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row['part_of_speech'] ?: '-'
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row['pronunciation'] ?: '-'
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row['example_sentence'] ?: '-'
                                    );
                                    ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No vocabulary records were found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>