<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<div class=" mt-5">
<footer  class="bg-dark text-white pt-4">
  <div class="container">
    <div class="row">
      
      <!-- Company Info -->
      <div class="col-md-3 mb-4">
        <h5>Company Name</h5>
        <p>Building innovative web solutions since 2025.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-3 mb-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#" class="text-white text-decoration-none">About</a></li>
          <li><a href="#" class="text-white text-decoration-none">Services</a></li>
          <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-3 mb-4">
        <h5>Contact</h5>
        <p>Email: info@example.com</p>
        <p>Phone: +1 234 567 890</p>
        <div class="mt-2">
          <a href="#" class="text-white me-2"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

      <!-- Subscribe Section -->
      <div class="col-md-3 mb-4">
        <h5>Subscribe</h5>
        <form>
          <div class="input-group">
            <input type="email" class="form-control" placeholder="Your email" aria-label="Email" required>
            <button class="btn btn-primary" type="submit">Subscribe</button>
          </div>
        </form>
      </div>

    </div>

    <hr class="bg-light" />

    <!-- Copyright -->
    <div class="text-center p-3">
      &copy; <?= date('Y') ?> Copyright:
      <a class="text-light text-decoration-none" href="">Blog Website</a>
    </div>
</footer>

</div>
<script type="text/javascript" src="assets/js/popper.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
    $_SESSION['type'] = '';
    $_SESSION['message'] = '';
?>
