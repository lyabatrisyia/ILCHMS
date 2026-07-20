<?php
include("../includes/user_auth.php");
include("../config/database.php");

$search = trim($_GET['search'] ?? '');
$heritageType = $_GET['heritage_type'] ?? '';

$sql = "
    SELECT
        cultural_heritage.*,
        language.english_name
    FROM cultural_heritage
    LEFT JOIN language
        ON cultural_heritage.primary_language_id
        = language.language_id
    WHERE 1 = 1
";

$types = "";
$parameters = [];

if ($search !== '') {
    $keyword = "%{$search}%";

    $sql .= "
        AND (
            cultural_heritage.common_name LIKE ?
            OR cultural_heritage.native_name LIKE ?
            OR cultural_heritage.description LIKE ?
            OR cultural_heritage.origin_location LIKE ?
            OR cultural_heritage.community_of_origin LIKE ?
        )
    ";

    $types .= "sssss";

    $parameters[] = $keyword;
    $parameters[] = $keyword;
    $parameters[] = $keyword;
    $parameters[] = $keyword;
    $parameters[] = $keyword;
}

$validTypes = [
    'Tangible',
    'Intangible',
    'Natural'
];

if (in_array($heritageType, $validTypes, true)) {
    $sql .= " AND cultural_heritage.heritage_type = ?";

    $types .= "s";
    $parameters[] = $heritageType;
}

$sql .= " ORDER BY cultural_heritage.heritage_id DESC";

$stmt = $conn->prepare($sql);

if ($types !== '') {
    $stmt->bind_param($types, ...$parameters);
}

$stmt->execute();
$heritage = $stmt->get_result();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar">
        <h3 class="page-title mb-0">Explore Cultural Heritage</h3>

        <small class="text-muted">
            Discover tangible, intangible and natural heritage records.
        </small>
    </div>

    <div class="table-card mt-4">

        <form method="GET" class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search name, community, location or description..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>

            <div class="col-md-3">

                <select name="heritage_type" class="form-select">

                    <option value="">All Heritage Types</option>

                    <?php foreach ($validTypes as $type): ?>

                        <option
                            value="<?php echo $type; ?>"
                            <?php
                            if ($heritageType === $type) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php echo $type; ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100">
                    Filter
                </button>
            </div>

        </form>

        <div class="row g-4">

            <?php if ($heritage->num_rows > 0): ?>

                <?php while ($row = $heritage->fetch_assoc()): ?>

                    <div class="col-md-6">

                        <div class="card h-100 shadow-sm">

                            <div class="card-body">

                                <div
                                    class="d-flex justify-content-between
                                           align-items-start"
                                >

                                    <h4>
                                        <?php
                                        echo htmlspecialchars(
                                            $row['common_name']
                                        );
                                        ?>
                                    </h4>

                                    <span class="badge bg-secondary">
                                        <?php
                                        echo htmlspecialchars(
                                            $row['heritage_type']
                                        );
                                        ?>
                                    </span>

                                </div>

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
                                    <strong>Subtype:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['heritage_subtype'] ?: '-'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Community of Origin:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['community_of_origin'] ?: '-'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Origin Location:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['origin_location'] ?: '-'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Historical Period:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['historical_period'] ?: '-'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Primary Language:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['english_name'] ?: '-'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Threat Level:</strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['threat_level'] ?: '-'
                                    );
                                    ?>
                                </p>

                                <p>
                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $row['description']
                                        )
                                    );
                                    ?>
                                </p>

                                <?php
                                if (
                                    !empty(
                                        $row['cultural_significance']
                                    )
                                ):
                                ?>

                                    <p>
                                        <strong>Cultural Significance:</strong>
                                        <br>

                                        <?php
                                        echo nl2br(
                                            htmlspecialchars(
                                                $row[
                                                    'cultural_significance'
                                                ]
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
                        No cultural heritage records were found.
                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>