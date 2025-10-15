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
  <section class="hero reveal">
    <h1>Care from anywhere</h1>
    <p>Teleconsultations, appointments, and secure medical records in one place.</p>
    <div class="actions">
      <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/register.php">Get Started</a>
      <a class="btn btn-secondary" href="<?= htmlspecialchars(baseUrl()) ?>/services.php">Explore Services</a>
    </div>
  </section>

  <section class="mt-2 reveal">
    <div class="stats slide-seq">
      <div class="stat"><div class="num" data-count-to="1200">0</div><div class="lbl">Patients</div></div>
      <div class="stat"><div class="num" data-count-to="320">0</div><div class="lbl">Teleconsults</div></div>
      <div class="stat"><div class="num" data-count-to="45">0</div><div class="lbl">Providers</div></div>
    </div>
  </section>

  <section class="mt-2 reveal">
    <div class="cards slide-seq">
      <div class="card"><div class="label">Appointments</div><div class="mt-1">Book and manage visits with clear status updates.</div></div>
      <div class="card"><div class="label">Teleconsults</div><div class="mt-1">Join secure video sessions from any modern browser.</div></div>
      <div class="card"><div class="label">Medical Records</div><div class="mt-1">Diagnosis, vitals and medications in a single timeline.</div></div>
      <div class="card"><div class="label">Notifications</div><div class="mt-1">Reminders for upcoming visits and important updates.</div></div>
    </div>
  </section>

  <section class="section section--narrow mt-2 reveal">
    <h3 class="h-underline">How it works</h3>
    <ol class="mt-1">
      <li>Register as a patient or doctor</li>
      <li>Request or confirm an appointment</li>
      <li>Join the teleconsult and review your records</li>
    </ol>
    <p class="callout mt-2">
      Ready to begin? <a href="<?= htmlspecialchars(baseUrl()) ?>/register.php">Create your account</a> or
      <a href="<?= htmlspecialchars(baseUrl()) ?>/services.php">explore services</a>.
    </p>
  </section>
<?php render_footer(); ?>
