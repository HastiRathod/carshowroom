<?php
/**
 * includes/footer.php
 * Include at the bottom of every page.
 */
?>
<footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h6 class="text-warning fw-bold">NAPP Automobile</h6>
                <p class="text-secondary small">Your one-stop destination for luxury cars &amp; superbikes. Authorized dealerships across India.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-warning fw-bold">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="/index.php" class="text-secondary text-decoration-none">Home</a></li>
                    <li><a href="/vehicle.php" class="text-secondary text-decoration-none">Browse Vehicles</a></li>
                    <li><a href="/booking.php" class="text-secondary text-decoration-none">Book a Test Drive</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-warning fw-bold">Contact</h6>
                <p class="text-secondary small mb-1"><i class="bi bi-telephone me-2"></i>+91 9876543210</p>
                <p class="text-secondary small mb-1"><i class="bi bi-envelope me-2"></i>support@nappauto.com</p>
                <div class="mt-2 d-flex gap-3">
                    <a href="#" class="text-secondary"><i class="bi bi-linkedin fs-5"></i></a>
                    <a href="#" class="text-secondary"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-secondary"><i class="bi bi-twitter-x fs-5"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-secondary small mb-0">&copy; <?= date('Y') ?> NAPP Automobile. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
