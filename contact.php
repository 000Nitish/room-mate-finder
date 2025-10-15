<?php
require_once __DIR__ . '/config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $pdo = db();

    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    try {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) 
                               VALUES (:name, :, :subject, :message)");
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':subject' => $subject,
            ':message' => $message
        ]);

        echo "<div class='alert alert-success text-center'>Message sent successfully!</div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger text-center'>Error: " . h($e->getMessage()) . "</div>";
    }
}
?>
<main class="container my-5">

  <section class="mb-5 text-center">
    <h2 class="text-success mb-3">Contact Us</h2>
    <p class="fs-5">We'd love to hear from you! Please reach out with any questions, feedback, or support needs.</p>
  </section>

  <div class="row g-5">
    
    <div class="col-md-7">
      <div class="card shadow-sm p-4">
        <h4 class="text-success mb-4">Send us a Message</h4>
        <form method="POST" action="contact.php">
          <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
          </div>
          <button type="submit" name="submit" class="btn btn-success px-4">Send Message</button>
        </form>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card shadow-sm p-4">
        <h4 class="text-success mb-4">Get in Touch</h4>
        <p><strong>Email:</strong> support@roommatefinder.com</p>
        <p><strong>Phone:</strong> +91 98765 43210</p>
        <p><strong>Address:</strong> 123 Green Street, Patna, Bihar, India</p>

        <h5 class="text-success mt-4">Follow Us</h5>
        <p>
          <a href="#" class="text-decoration-none me-3"><i class="bi bi-facebook"></i> Facebook</a>
          <a href="#" class="text-decoration-none me-3"><i class="bi bi-twitter"></i> Twitter</a>
          <a href="#" class="text-decoration-none"><i class="bi bi-instagram"></i> Instagram</a>
        </p>
      </div>
    </div>

  </div>

</main>

<?php include 'footer.php'; ?> 
