<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

$user = currentUser();
if ($user) {
  header('Location: /dashboard.php');
  exit;
}

render_header('Welcome', 'page-home');
?>
  <div class="bg-slider" aria-hidden="true">
    <div class="bg-slide active" style="background-image:url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=1920&auto=format&fit=crop')"></div>
    <div class="bg-slide" style="background-image:url('https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?q=80&w=1920&auto=format&fit=crop')"></div>
    <div class="bg-slide" style="background-image:url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1920&auto=format&fit=crop')"></div>
  </div>
<?php
?>
  <section>
    <h2>Welcome to Patient Centered Care</h2>
    <p>Access remote consultations, manage appointments, and view health records securely.</p>
    <p>
      <a class="btn" href="/register.php">Get Started</a>
      <a class="btn btn-secondary" href="/login.php">Login</a>
    </p>
  </section>
<?php render_footer(); ?>


