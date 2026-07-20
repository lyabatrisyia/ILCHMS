<?php
include("../includes/user_auth.php");
include("../config/database.php");

$user_id = $_SESSION['user_id'];

// Count total records
$totalLanguages = $conn
    ->query("SELECT COUNT(*) AS total FROM language")
    ->fetch_assoc()['total'];

$totalVocabulary = $conn
    ->query("SELECT COUNT(*) AS total FROM vocabulary")
    ->fetch_assoc()['total'];

$totalHeritage = $conn
    ->query("SELECT COUNT(*) AS total FROM cultural_heritage")
    ->fetch_assoc()['total'];

// Count submissions made by the current user
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM submission
     WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$mySubmissions = $result->fetch_assoc()['total'];

$stmt->close();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title mb-0">User Dashboard</h3>
            <small class="text-muted">
                Explore and contribute indigenous knowledge.
            </small>
        </div>

        <span>
            Welcome,
            <strong>
                <?php
                echo htmlspecialchars(
                    $_SESSION['full_name'] ?? 'User'
                );
                ?>
            </strong>
        </span>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6>
                        <i class="bi bi-translate"></i>
                        Languages
                    </h6>

                    <h2><?php echo $totalLanguages; ?></h2>

                    <a href="languages.php"
                       class="btn btn-sm btn-primary">
                        Explore
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6>
                        <i class="bi bi-journal-bookmark-fill"></i>
                        Vocabulary
                    </h6>

                    <h2><?php echo $totalVocabulary; ?></h2>

                    <a href="vocabulary.php"
                       class="btn btn-sm btn-gold">
                        View Words
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6>
                        <i class="bi bi-bank"></i>
                        Heritage
                    </h6>

                    <h2><?php echo $totalHeritage; ?></h2>

                    <a href="heritage.php"
                       class="btn btn-sm btn-primary">
                        View Heritage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6>
                        <i class="bi bi-clock-history"></i>
                        My Submissions
                    </h6>

                    <h2><?php echo $mySubmissions; ?></h2>

                    <a href="my_submissions.php"
                       class="btn btn-sm btn-secondary">
                        Track
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="table-card mt-4">
        <h5>Contribute Cultural Knowledge</h5>

        <p class="text-muted">
            Help preserve indigenous languages and cultural heritage
            by submitting new knowledge for admin review.
        </p>

        <a href="contribute.php" class="btn btn-dark">
            <i class="bi bi-upload"></i>
            Submit Contribution
        </a>
    </div>

</div>

<?php include("../includes/footer.php"); ?>