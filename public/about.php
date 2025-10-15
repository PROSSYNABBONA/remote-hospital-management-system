<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

render_header('About', 'page-about');
?>
  <section class="section section--narrow reveal">
    <h2 class="h-underline">About Patient Centered Care</h2>
    <p class="muted">We’re building an accessible, secure, and <span class="accent">patient-first</span> digital health platform.</p>
    <div class="cards mt-2 reveal slide-seq">
      <div class="card"><div class="label">Our Mission</div><div class="mt-1">Reduce barriers to care by connecting patients and providers online with trustworthy tools.</div></div>
      <div class="card"><div class="label">Our Approach</div><div class="mt-1">Start simple—appointments, video consults, and records—then iterate with feedback.</div></div>
      <div class="card"><div class="label">Security</div><div class="mt-1">Hashed passwords, CSRF protection, prepared statements, and role-based access control.</div></div>
    </div>
    <h3 class="mt-3 h-underline">Values</h3>
    <ul>
      <li>Privacy and respect for patient data</li>
      <li>Inclusive access regardless of location</li>
      <li>Usability and clarity in every workflow</li>
    </ul>
  </section>

  <section class="section section--narrow mt-3 reveal">
    <h3 class="h-underline">Our Story</h3>
    <p class="mt-1">We started this project to reduce travel burdens and waiting times, while keeping clinicians focused on care rather than admin. We partner with providers to evolve features based on real‑world feedback.</p>
  </section>

  <section class="section section--narrow mt-3 reveal">
    <h3 class="h-underline">Roadmap</h3>
    <div class="cards mt-2 slide-seq">
      <div class="card"><div class="label">Secure Messaging</div><div class="mt-1">Asynchronous patient‑doctor messages with attachments and notifications.</div></div>
      <div class="card"><div class="label">E‑Prescriptions</div><div class="mt-1">Standardized prescriptions with printable/downloadable formats.</div></div>
      <div class="card"><div class="label">Reports & Exports</div><div class="mt-1">Export data (CSV/PDF) and admin reports for oversight.</div></div>
    </div>
  </section>
<?php render_footer(); ?>


