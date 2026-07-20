<?php
include("../includes/user_auth.php");
include("../config/database.php");

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $keyword = "%{$search}%";

    $sql = "
        SELECT
            language.*,
            COUNT(vocabulary.vocabulary_id) AS vocabulary_count
        FROM language
        LEFT JOIN vocabulary
            ON language.language_id = vocabulary.language_id
        WHERE language.english_name LIKE ?
           OR language.native_name LIKE ?
           OR language.iso_639_3 LIKE ?
           OR language.language_family LIKE ?
        GROUP BY language.language_id
        ORDER BY language.english_name ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssss",
        $keyword,
        $keyword,
        $keyword,
        $keyword
    );
    $stmt->execute();
    $languages = $stmt->get_result();
} else {
    $sql = "
        SELECT
            language.*,
            COUNT(vocabulary.vocabulary_id) AS vocabulary_count
        FROM language
        LEFT JOIN vocabulary
            ON language.language_id = vocabulary.language_id
        GROUP BY language.language_id
        ORDER BY language.english_name ASC
    ";

    $languages = $conn->query($sql);
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">Explore Languages</h3>

        <small class="text-muted">
            Discover indigenous languages recorded in the repository.
        </small>
    </div>

    <div class="table-card mt-4">

        <form method="GET" class="row g-2 mb-4">

            <div class="col-md-9">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search language name, ISO code or language family..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100">
                    Search
                </button>
            </div>

        </form>

        <div class="row g-4">

            <?php if ($languages->num_rows > 0): ?>

                <?php while ($row = $languages->fetch_assoc()): ?>

                    <div class="col-md-6">

                        <div class="card h-100 shadow-sm">

                            <div class="card-body">

                                <h4 class="mb-1">
                                    <?php
                                    echo htmlspecialchars(
                                        $row['english_name']
                                    );
                                    ?>
                                </h4>

                                <?php if (!empty($row['native_name'])): ?>

                                    <p class="text-muted">
                                        <?php
                                        echo htmlspecialchars(
                                            $row['native_name']
                                        );
                                        ?>
                                    </p>

                                <?php endif; ?>

                                <p>
                                    <strong>ISO 639-3:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['iso_639_3'] ?: 'Not specified'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Writing Script:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['script'] ?: 'Not specified'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Text Direction:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['text_direction']
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Language Family:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['language_family']
                                            ?: 'Not specified'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Vitality Status:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['vitality_status']
                                            ?: 'Not assessed'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Estimated Speakers:</strong>

                                    <?php
                                    echo $row['estimated_speakers'] !== null
                                        ? number_format(
                                            $row['estimated_speakers']
                                        )
                                        : 'Not specified';
                                    ?>
                                </p>

                                <p>
                                    <strong>Vocabulary Records:</strong>

                                    <?php
                                    echo (int) $row['vocabulary_count'];
                                    ?>
                                </p>

                                <?php if (!empty($row['description'])): ?>

                                    <p class="mb-0">
                                        <?php
                                        echo nl2br(
                                            htmlspecialchars(
                                                $row['description']
                                            )
                                        );
                                        ?>
                                    </p>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="alert alert-info">
                        No language records were found.
                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>