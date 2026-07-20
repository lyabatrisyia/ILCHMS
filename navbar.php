<?php
$currentRole = $_SESSION["role"] ?? "";
$currentPage = basename($_SERVER["PHP_SELF"] ?? "");

$isAdmin = ($currentRole === "Admin");
$isUser = ($currentRole === "User");

function sidebarActive(
    string $pageName,
    string $currentPage
): string {
    return $pageName === $currentPage
        ? "active"
        : "";
}
?>

<button
    type="button"
    class="mobile-menu-btn"
    id="mobileMenuBtn"
    aria-label="Open navigation menu"
    aria-controls="sidebarMenu"
    aria-expanded="false"
>
    <i class="bi bi-list"></i>
</button>

<div
    class="sidebar-overlay"
    id="sidebarOverlay"
></div>

<div class="container-fluid">

    <div class="row">

        <div
            class="col-md-2 sidebar"
            id="sidebarMenu"
        >

            <h3 class="text-center text-white mt-2">
                WarisanPusaka
            </h3>

            <div class="subtitle">
                Digital Heritage Repository
            </div>

            <hr class="text-light">

            <?php if ($isAdmin): ?>

                <a
                    href="../admin/dashboard.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "dashboard.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a
                    href="../admin/users.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "users.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-people-fill"></i>
                    Users
                </a>

                <a
                    href="../admin/languages.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "languages.php",
                        $currentPage
                    );

                    if (
                        in_array(
                            $currentPage,
                            [
                                "add_language.php",
                                "edit_language.php"
                            ],
                            true
                        )
                    ) {
                        echo " active";
                    }
                    ?>"
                >
                    <i class="bi bi-translate"></i>
                    Languages
                </a>

                <a
                    href="../admin/vocabulary.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "vocabulary.php",
                        $currentPage
                    );

                    if (
                        in_array(
                            $currentPage,
                            [
                                "add_vocabulary.php",
                                "edit_vocabulary.php"
                            ],
                            true
                        )
                    ) {
                        echo " active";
                    }
                    ?>"
                >
                    <i class="bi bi-journal-bookmark-fill"></i>
                    Vocabulary
                </a>

                <a
                    href="../admin/heritage.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "heritage.php",
                        $currentPage
                    );

                    if (
                        in_array(
                            $currentPage,
                            [
                                "add_heritage.php",
                                "edit_heritage.php"
                            ],
                            true
                        )
                    ) {
                        echo " active";
                    }
                    ?>"
                >
                    <i class="bi bi-bank"></i>
                    Heritage
                </a>

                <a
                    href="../admin/submissions.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "submissions.php",
                        $currentPage
                    );

                    if (
                        $currentPage ===
                        "review_submission.php"
                    ) {
                        echo " active";
                    }
                    ?>"
                >
                    <i class="bi bi-file-earmark-text"></i>
                    Submissions
                </a>

                <a
                    href="../admin/reports.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "reports.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-bar-chart-line"></i>
                    Reports
                </a>

            <?php elseif ($isUser): ?>

                <a
                    href="../user/dashboard.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "dashboard.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a
                    href="../user/languages.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "languages.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-translate"></i>
                    Languages
                </a>

                <a
                    href="../user/vocabulary.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "vocabulary.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-journal-bookmark-fill"></i>
                    Vocabulary
                </a>

                <a
                    href="../user/heritage.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "heritage.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-bank"></i>
                    Heritage
                </a>

                <a
                    href="../user/contribute.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "contribute.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-upload"></i>
                    Contribute
                </a>

                <a
                    href="../user/my_submissions.php"
                    class="sidebar-link <?php
                    echo sidebarActive(
                        "my_submissions.php",
                        $currentPage
                    );
                    ?>"
                >
                    <i class="bi bi-clock-history"></i>
                    My Submissions
                </a>

            <?php else: ?>

                <div class="alert alert-warning small mx-2">

                    Your account role could not be identified.

                </div>

            <?php endif; ?>

            <hr class="text-light">

            <a
                href="../logout.php"
                class="text-danger sidebar-link"
            >
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>

        <div class="col-md-10 content-area">