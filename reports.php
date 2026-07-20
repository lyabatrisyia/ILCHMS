<?php
include("../includes/admin_auth.php");
include("../config/database.php");

/*
|--------------------------------------------------------------------------
| Summary Statistics
|--------------------------------------------------------------------------
*/

$totalLanguages = 0;
$totalVocabulary = 0;
$totalHeritage = 0;
$totalUsers = 0;
$totalSubmissions = 0;
$pendingSubmissions = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM language"
);

if ($result) {
    $totalLanguages =
        (int) $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM vocabulary"
);

if ($result) {
    $totalVocabulary =
        (int) $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM cultural_heritage"
);

if ($result) {
    $totalHeritage =
        (int) $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users"
);

if ($result) {
    $totalUsers =
        (int) $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM submission"
);

if ($result) {
    $totalSubmissions =
        (int) $result->fetch_assoc()["total"];
}

$pendingStmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM submission
     WHERE LOWER(status) = 'pending'"
);

if ($pendingStmt) {

    $pendingStmt->execute();

    $pendingResult =
        $pendingStmt->get_result()->fetch_assoc();

    $pendingSubmissions =
        (int) ($pendingResult["total"] ?? 0);

    $pendingStmt->close();
}

/*
|--------------------------------------------------------------------------
| Language Vitality Report
|--------------------------------------------------------------------------
*/

$languageVitalityReport = $conn->query(
    "SELECT
        CASE
            WHEN vitality_status IS NULL
            OR vitality_status = ''
            THEN 'Not Specified'
            ELSE vitality_status
        END AS vitality_status,
        COUNT(*) AS total
     FROM language
     GROUP BY
        CASE
            WHEN vitality_status IS NULL
            OR vitality_status = ''
            THEN 'Not Specified'
            ELSE vitality_status
        END
     ORDER BY total DESC"
);

if (!$languageVitalityReport) {
    die(
        "Unable to generate the language vitality report: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Vocabulary by Language Report
|--------------------------------------------------------------------------
*/

$vocabularyByLanguage = $conn->query(
    "SELECT
        language.language_id,
        language.english_name,
        language.native_name,
        COUNT(vocabulary.vocabulary_id) AS vocabulary_total
     FROM language
     LEFT JOIN vocabulary
        ON language.language_id
        = vocabulary.language_id
     GROUP BY
        language.language_id,
        language.english_name,
        language.native_name
     ORDER BY vocabulary_total DESC,
        language.english_name ASC"
);

if (!$vocabularyByLanguage) {
    die(
        "Unable to generate the vocabulary report: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Heritage Threat-Level Report
|--------------------------------------------------------------------------
*/

$heritageThreatReport = $conn->query(
    "SELECT
        CASE
            WHEN threat_level IS NULL
            OR threat_level = ''
            THEN 'Not Assessed'
            ELSE threat_level
        END AS threat_level,
        COUNT(*) AS total
     FROM cultural_heritage
     GROUP BY
        CASE
            WHEN threat_level IS NULL
            OR threat_level = ''
            THEN 'Not Assessed'
            ELSE threat_level
        END
     ORDER BY total DESC"
);

if (!$heritageThreatReport) {
    die(
        "Unable to generate the heritage threat report: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Heritage by Type Report
|--------------------------------------------------------------------------
*/

$heritageTypeReport = $conn->query(
    "SELECT
        CASE
            WHEN heritage_type IS NULL
            OR heritage_type = ''
            THEN 'Not Specified'
            ELSE heritage_type
        END AS heritage_type,
        COUNT(*) AS total
     FROM cultural_heritage
     GROUP BY
        CASE
            WHEN heritage_type IS NULL
            OR heritage_type = ''
            THEN 'Not Specified'
            ELSE heritage_type
        END
     ORDER BY total DESC,
        heritage_type ASC"
);

if (!$heritageTypeReport) {
    die(
        "Unable to generate the heritage type report: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Submission Status Report
|--------------------------------------------------------------------------
*/

$submissionStatusReport = $conn->query(
    "SELECT
        CASE
            WHEN status IS NULL
            OR status = ''
            THEN 'Not Specified'
            ELSE status
        END AS submission_status,
        COUNT(*) AS total
     FROM submission
     GROUP BY
        CASE
            WHEN status IS NULL
            OR status = ''
            THEN 'Not Specified'
            ELSE status
        END
     ORDER BY total DESC"
);

if (!$submissionStatusReport) {
    die(
        "Unable to generate the submission status report: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Submission Type Report
|--------------------------------------------------------------------------
*/

$submissionTypeReport = $conn->query(
    "SELECT
        CASE
            WHEN submission_type IS NULL
            OR submission_type = ''
            THEN 'Not Specified'
            ELSE submission_type
        END AS submission_type,
        COUNT(*) AS total
     FROM submission
     GROUP BY
        CASE
            WHEN submission_type IS NULL
            OR submission_type = ''
            THEN 'Not Specified'
            ELSE submission_type
        END
     ORDER BY total DESC,
        submission_type ASC"
);

if (!$submissionTypeReport) {
    die(
        "Unable to generate the submission type report: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Recent Submission Records
|--------------------------------------------------------------------------
*/

$recentSubmissions = $conn->query(
    "SELECT
        submission.submission_id,
        submission.submission_title,
        submission.submission_type,
        submission.submission_date,
        submission.status,
        users.full_name AS contributor_name
     FROM submission
     LEFT JOIN users
        ON submission.user_id = users.user_id
     ORDER BY submission.submission_date DESC,
        submission.submission_id DESC
     LIMIT 10"
);

if (!$recentSubmissions) {
    die(
        "Unable to retrieve recent submissions: "
        . $conn->error
    );
}

/*
|--------------------------------------------------------------------------
| Most Documented Heritage Records
|--------------------------------------------------------------------------
*/

$heritageVocabularyReport = $conn->query(
    "SELECT
        cultural_heritage.heritage_id,
        cultural_heritage.common_name,
        cultural_heritage.heritage_type,
        COUNT(
            heritage_vocabulary.vocabulary_id
        ) AS vocabulary_total
     FROM cultural_heritage
     LEFT JOIN heritage_vocabulary
        ON cultural_heritage.heritage_id
        = heritage_vocabulary.heritage_id
     GROUP BY
        cultural_heritage.heritage_id,
        cultural_heritage.common_name,
        cultural_heritage.heritage_type
     ORDER BY vocabulary_total DESC,
        cultural_heritage.common_name ASC
     LIMIT 10"
);

if (!$heritageVocabularyReport) {
    die(
        "Unable to generate the heritage vocabulary report: "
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
                System Reports
            </h3>

            <small class="text-muted">
                Review the overall content, contribution and preservation
                statistics of WarisanPusaka.
            </small>

        </div>

        <button
            type="button"
            class="btn btn-outline-dark"
            onclick="window.print();"
        >
            <i class="bi bi-printer"></i>
            Print Report
        </button>

    </div>

    <!-- Summary Cards -->

    <div class="row mt-4">

        <div class="col-xl-4 col-md-6 mb-3">

            <div class="table-card h-100">

                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <div>

                        <small class="text-muted">
                            Total Languages
                        </small>

                        <h2 class="mb-0">
                            <?php echo $totalLanguages; ?>
                        </h2>

                    </div>

                    <i
                        class="bi bi-translate fs-1 text-secondary"
                    ></i>

                </div>

            </div>

        </div>

        <div class="col-xl-4 col-md-6 mb-3">

            <div class="table-card h-100">

                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <div>

                        <small class="text-muted">
                            Total Vocabulary
                        </small>

                        <h2 class="mb-0">
                            <?php echo $totalVocabulary; ?>
                        </h2>

                    </div>

                    <i
                        class="bi bi-journal-text fs-1 text-secondary"
                    ></i>

                </div>

            </div>

        </div>

        <div class="col-xl-4 col-md-6 mb-3">

            <div class="table-card h-100">

                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <div>

                        <small class="text-muted">
                            Heritage Records
                        </small>

                        <h2 class="mb-0">
                            <?php echo $totalHeritage; ?>
                        </h2>

                    </div>

                    <i
                        class="bi bi-bank fs-1 text-secondary"
                    ></i>

                </div>

            </div>

        </div>

        <div class="col-xl-4 col-md-6 mb-3">

            <div class="table-card h-100">

                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <div>

                        <small class="text-muted">
                            Registered Users
                        </small>

                        <h2 class="mb-0">
                            <?php echo $totalUsers; ?>
                        </h2>

                    </div>

                    <i
                        class="bi bi-people fs-1 text-secondary"
                    ></i>

                </div>

            </div>

        </div>

        <div class="col-xl-4 col-md-6 mb-3">

            <div class="table-card h-100">

                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <div>

                        <small class="text-muted">
                            Total Submissions
                        </small>

                        <h2 class="mb-0">
                            <?php echo $totalSubmissions; ?>
                        </h2>

                    </div>

                    <i
                        class="bi bi-inbox fs-1 text-secondary"
                    ></i>

                </div>

            </div>

        </div>

        <div class="col-xl-4 col-md-6 mb-3">

            <div class="table-card h-100">

                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <div>

                        <small class="text-muted">
                            Pending Submissions
                        </small>

                        <h2 class="mb-0">
                            <?php echo $pendingSubmissions; ?>
                        </h2>

                    </div>

                    <i
                        class="bi bi-hourglass-split fs-1 text-secondary"
                    ></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Language and Vocabulary Reports -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="table-card h-100">

                <h5 class="mb-3">
                    Language Vitality Status
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-striped align-middle mb-0"
                    >

                        <thead>

                            <tr>
                                <th>Vitality Status</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            if (
                                $languageVitalityReport->num_rows > 0
                            ):
                            ?>

                                <?php
                                while (
                                    $row =
                                    $languageVitalityReport
                                        ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $row[
                                                    "vitality_status"
                                                ]
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo (int) $row["total"];
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="text-center text-muted"
                                    >
                                        No language data is available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="table-card h-100">

                <h5 class="mb-3">
                    Vocabulary by Language
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-striped align-middle mb-0"
                    >

                        <thead>

                            <tr>
                                <th>Language</th>
                                <th>Vocabulary Records</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            if (
                                $vocabularyByLanguage->num_rows > 0
                            ):
                            ?>

                                <?php
                                while (
                                    $row =
                                    $vocabularyByLanguage
                                        ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>

                                            <strong>
                                                <?php
                                                echo htmlspecialchars(
                                                    $row[
                                                        "english_name"
                                                    ]
                                                );
                                                ?>
                                            </strong>

                                            <?php
                                            if (
                                                !empty(
                                                    $row[
                                                        "native_name"
                                                    ]
                                                )
                                            ):
                                            ?>

                                                <div
                                                    class="small text-muted"
                                                >
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row[
                                                            "native_name"
                                                        ]
                                                    );
                                                    ?>
                                                </div>

                                            <?php endif; ?>

                                        </td>

                                        <td>
                                            <?php
                                            echo (int)
                                                $row[
                                                    "vocabulary_total"
                                                ];
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="text-center text-muted"
                                    >
                                        No vocabulary data is available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Heritage Reports -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="table-card h-100">

                <h5 class="mb-3">
                    Heritage Threat Levels
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-striped align-middle mb-0"
                    >

                        <thead>

                            <tr>
                                <th>Threat Level</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            if (
                                $heritageThreatReport->num_rows > 0
                            ):
                            ?>

                                <?php
                                while (
                                    $row =
                                    $heritageThreatReport
                                        ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $row["threat_level"]
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo (int) $row["total"];
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="text-center text-muted"
                                    >
                                        No heritage threat data is available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="table-card h-100">

                <h5 class="mb-3">
                    Heritage by Type
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-striped align-middle mb-0"
                    >

                        <thead>

                            <tr>
                                <th>Heritage Type</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            if (
                                $heritageTypeReport->num_rows > 0
                            ):
                            ?>

                                <?php
                                while (
                                    $row =
                                    $heritageTypeReport
                                        ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $row["heritage_type"]
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo (int) $row["total"];
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="text-center text-muted"
                                    >
                                        No heritage type data is available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Submission Reports -->

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="table-card h-100">

                <h5 class="mb-3">
                    Submission Status
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-striped align-middle mb-0"
                    >

                        <thead>

                            <tr>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            if (
                                $submissionStatusReport->num_rows > 0
                            ):
                            ?>

                                <?php
                                while (
                                    $row =
                                    $submissionStatusReport
                                        ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>

                                            <?php
                                            $status =
                                                $row[
                                                    "submission_status"
                                                ];

                                            $badgeClass =
                                                "bg-secondary";

                                            if (
                                                strtolower($status)
                                                === "approved"
                                            ) {
                                                $badgeClass =
                                                    "bg-success";
                                            } elseif (
                                                strtolower($status)
                                                === "rejected"
                                            ) {
                                                $badgeClass =
                                                    "bg-danger";
                                            } elseif (
                                                strtolower($status)
                                                === "pending"
                                            ) {
                                                $badgeClass =
                                                    "bg-warning text-dark";
                                            }
                                            ?>

                                            <span
                                                class="badge <?php
                                                echo $badgeClass;
                                                ?>"
                                            >
                                                <?php
                                                echo htmlspecialchars(
                                                    ucfirst($status)
                                                );
                                                ?>
                                            </span>

                                        </td>

                                        <td>
                                            <?php
                                            echo (int) $row["total"];
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="text-center text-muted"
                                    >
                                        No submission status data is available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="table-card h-100">

                <h5 class="mb-3">
                    Submission Types
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-striped align-middle mb-0"
                    >

                        <thead>

                            <tr>
                                <th>Submission Type</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            if (
                                $submissionTypeReport->num_rows > 0
                            ):
                            ?>

                                <?php
                                while (
                                    $row =
                                    $submissionTypeReport
                                        ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $row[
                                                    "submission_type"
                                                ]
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo (int) $row["total"];
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="text-center text-muted"
                                    >
                                        No submission type data is available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Recent Submissions -->

    <div class="table-card mb-4">

        <div
            class="d-flex justify-content-between align-items-center mb-3"
        >

            <h5 class="mb-0">
                Recent Submissions
            </h5>

            <a
                href="submissions.php"
                class="btn btn-sm btn-outline-dark"
            >
                View All Submissions
            </a>

        </div>

        <div class="table-responsive">

            <table
                class="table table-striped align-middle mb-0"
            >

                <thead>

                    <tr>
                        <th>Title</th>
                        <th>Contributor</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    if (
                        $recentSubmissions->num_rows > 0
                    ):
                    ?>

                        <?php
                        while (
                            $row =
                            $recentSubmissions->fetch_assoc()
                        ):
                        ?>

                            <tr>

                                <td>

                                    <a
                                        href="review_submission.php?id=<?php
                                        echo (int)
                                            $row[
                                                "submission_id"
                                            ];
                                        ?>"
                                        class="text-decoration-none"
                                    >
                                        <?php
                                        echo htmlspecialchars(
                                            $row[
                                                "submission_title"
                                            ]
                                        );
                                        ?>
                                    </a>

                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row[
                                            "contributor_name"
                                        ] ?: "Unknown User"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row[
                                            "submission_type"
                                        ] ?: "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    if (
                                        !empty(
                                            $row[
                                                "submission_date"
                                            ]
                                        )
                                    ) {
                                        echo htmlspecialchars(
                                            date(
                                                "d M Y",
                                                strtotime(
                                                    $row[
                                                        "submission_date"
                                                    ]
                                                )
                                            )
                                        );
                                    } else {
                                        echo "-";
                                    }
                                    ?>
                                </td>

                                <td>

                                    <?php
                                    $status =
                                        $row["status"]
                                        ?: "Not Specified";

                                    $badgeClass =
                                        "bg-secondary";

                                    if (
                                        strtolower($status)
                                        === "approved"
                                    ) {
                                        $badgeClass =
                                            "bg-success";
                                    } elseif (
                                        strtolower($status)
                                        === "rejected"
                                    ) {
                                        $badgeClass =
                                            "bg-danger";
                                    } elseif (
                                        strtolower($status)
                                        === "pending"
                                    ) {
                                        $badgeClass =
                                            "bg-warning text-dark";
                                    }
                                    ?>

                                    <span
                                        class="badge <?php
                                        echo $badgeClass;
                                        ?>"
                                    >
                                        <?php
                                        echo htmlspecialchars(
                                            ucfirst($status)
                                        );
                                        ?>
                                    </span>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="5"
                                class="text-center text-muted"
                            >
                                No submission records are available.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- Heritage Vocabulary Relationships -->

    <div class="table-card mb-4">

        <h5 class="mb-3">
            Heritage Records with Related Vocabulary
        </h5>

        <div class="table-responsive">

            <table
                class="table table-striped align-middle mb-0"
            >

                <thead>

                    <tr>
                        <th>Heritage Name</th>
                        <th>Heritage Type</th>
                        <th>Related Vocabulary</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    if (
                        $heritageVocabularyReport->num_rows > 0
                    ):
                    ?>

                        <?php
                        while (
                            $row =
                            $heritageVocabularyReport
                                ->fetch_assoc()
                        ):
                        ?>

                            <tr>

                                <td>

                                    <a
                                        href="edit_heritage.php?id=<?php
                                        echo (int)
                                            $row["heritage_id"];
                                        ?>"
                                        class="text-decoration-none"
                                    >
                                        <?php
                                        echo htmlspecialchars(
                                            $row["common_name"]
                                        );
                                        ?>
                                    </a>

                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $row[
                                            "heritage_type"
                                        ] ?: "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo (int)
                                        $row[
                                            "vocabulary_total"
                                        ];
                                    ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="3"
                                class="text-center text-muted"
                            >
                                No heritage records are available.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<style>
@media print {

    .sidebar,
    .navbar,
    .topbar .btn,
    .btn {
        display: none !important;
    }

    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }

    .table-card {
        box-shadow: none !important;
        border: 1px solid #dddddd !important;
        break-inside: avoid;
    }
}
</style>

<?php include("../includes/footer.php"); ?>