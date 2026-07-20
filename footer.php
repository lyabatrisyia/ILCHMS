        </div>

    </div>

</div>

<footer class="text-center mt-4 mb-3 text-muted">

    <small>

        © <?php echo date("Y"); ?>

        WarisanPusaka

        <br>

        Indigenous Language & Cultural Heritage Management System

    </small>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const mobileMenuBtn =
        document.getElementById("mobileMenuBtn");

    const sidebarMenu =
        document.getElementById("sidebarMenu");

    const sidebarOverlay =
        document.getElementById("sidebarOverlay");

    const sidebarLinks =
        document.querySelectorAll(".sidebar-link");

    function openSidebar() {

        if (!sidebarMenu) return;

        sidebarMenu.classList.add("active");

        if (sidebarOverlay) {
            sidebarOverlay.classList.add("active");
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.setAttribute(
                "aria-expanded",
                "true"
            );
        }

    }

    function closeSidebar() {

        if (!sidebarMenu) return;

        sidebarMenu.classList.remove("active");

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove("active");
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.setAttribute(
                "aria-expanded",
                "false"
            );
        }

    }

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener(
            "click",
            openSidebar
        );
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener(
            "click",
            closeSidebar
        );
    }

    sidebarLinks.forEach(function (link) {

        link.addEventListener(
            "click",
            closeSidebar
        );

    });

    document.addEventListener(
        "keydown",
        function (event) {

            if (event.key === "Escape") {
                closeSidebar();
            }

        }
    );

});

</script>

</body>

</html>