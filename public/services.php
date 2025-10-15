<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

render_header('Services', 'page-services');
?>
  <section class="section section--narrow reveal">
    <h2 class="h-underline">Our Services</h2>
    <p class="muted">Everything you need to access <span class="accent">quality care</span> from anywhere.</p>

    <div class="cards mt-2 reveal slide-seq">
      <div class="card">
        <div class="label">Teleconsultations</div>
        <div class="mt-1">Secure, real-time video sessions between patients and clinicians with calendar invites and meeting links.</div>
      </div>
      <div class="card">
        <div class="label">Appointments</div>
        <div class="mt-1">Request, confirm, and manage visits. Doctors can assign, confirm, complete, or cancel with status tracking.</div>
      </div>
      <div class="card">
        <div class="label">Medical Records</div>
        <div class="mt-1">Structured notes including diagnosis, vitals, and medications. Patients can view their history anytime.</div>
      </div>
      <div class="card">
        <div class="label">Notifications</div>
        <div class="mt-1">Reminders for upcoming appointments and updates to medical records to keep everyone in sync.</div>
      </div>
      <div class="card">
        <div class="label">Messaging</div>
        <div class="mt-1">Private, secure messaging to clarify care plans and follow-ups (coming soon).</div>
      </div>
      <div class="card">
        <div class="label">Analytics</div>
        <div class="mt-1">Clinician dashboards for activity and appointment outcomes to support better decisions.</div>
      </div>
    </div>

    <h3 class="mt-3 h-underline">How it works</h3>
    <ol class="mt-1 reveal slide-seq">
      <li>Register as a patient or doctor</li>
      <li>Book or manage an appointment</li>
      <li>Join your teleconsult and review records</li>
    </ol>

    <p class="mt-2 reveal callout">
      <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/register.php">Get Started</a>
      <a class="btn btn-secondary" href="<?= htmlspecialchars(baseUrl()) ?>/contact.php">Contact Us</a>
    </p>
  </section>

  <section class="section section--narrow mt-3 reveal">
    <h3 class="h-underline">Teleconsult Workflow</h3>
    <div class="cards mt-2 slide-seq">
      <div class="card">
        <div class="label">1) Book</div>
        <div class="mt-1">Pick a suitable date and time from the Appointments page and tell us your reason.</div>
      </div>
      <div class="card">
        <div class="label">2) Confirm</div>
        <div class="mt-1">Your doctor assigns the visit and shares a meeting link. You’ll see a Join button.</div>
      </div>
      <div class="card">
        <div class="label">3) Consult</div>
        <div class="mt-1">Join the secure video session from any modern browser—no installs required.</div>
      </div>
      <div class="card">
        <div class="label">4) Follow‑up</div>
        <div class="mt-1">Your doctor records diagnosis, vitals and medications. You can review them anytime.</div>
      </div>
    </div>
  </section>

  <section class="section section--narrow mt-3 reveal">
    <h3 class="h-underline">Security & Compliance</h3>
    <div class="cards mt-2 slide-seq">
      <div class="card"><div class="label">Transport Security</div><div class="mt-1">HTTPS recommended; session cookies are HttpOnly and can be marked Secure in production.</div></div>
      <div class="card"><div class="label">Account Safety</div><div class="mt-1">Passwords are hashed; CSRF tokens protect forms; queries use prepared statements.</div></div>
      <div class="card"><div class="label">Data Controls</div><div class="mt-1">Role‑based access for patients, doctors and admins to keep data appropriately scoped.</div></div>
    </div>
  </section>

  <section class="section section--narrow mt-3 reveal">
    <h3 class="h-underline">Designed For</h3>
    <div class="cards mt-2 slide-seq">
      <div class="card">
        <div class="label">Patients</div>
        <ul class="mt-1">
          <li>Simple booking and reminders</li>
          <li>Medical records in one place</li>
          <li>Teleconsults from phone or laptop</li>
        </ul>
      </div>
      <div class="card">
        <div class="label">Providers</div>
        <ul class="mt-1">
          <li>Fast appointment triage and status updates</li>
          <li>Structured notes (diagnosis, vitals, meds)</li>
          <li>Dashboards for activity overview</li>
        </ul>
      </div>
    </div>
    <p class="mt-2 callout reveal">Have questions about your use case? <a href="<?= htmlspecialchars(baseUrl()) ?>/contact.php">Contact us</a> and we’ll help you get started.</p>
  </section>
<?php render_footer(); ?>


