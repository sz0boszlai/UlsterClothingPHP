<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Contact</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="contact.css" />
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div class="page-title">
    <h1>Contact</h1>
    <p>Got a question? We try to reply within one working day.</p>
  </div>

  <div class="contact-layout">

    <div class="contact-form">
      <h2>Send a message</h2>
      <form onsubmit="handleContact(event)">
        <div class="form-row">
          <div class="form-group">
            <label for="cFirst">First Name</label>
            <input type="text" id="cFirst" placeholder="First name" required />
          </div>
          <div class="form-group">
            <label for="cLast">Last Name</label>
            <input type="text" id="cLast" placeholder="Last name" required />
          </div>
        </div>
        <div class="form-group">
          <label for="cEmail">Email</label>
          <input type="email" id="cEmail" placeholder="your@email.com" required />
        </div>
        <div class="form-group">
          <label for="cSubject">What's it about?</label>
          <select id="cSubject">
            <option value="">Pick a topic…</option>
            <option>My order</option>
            <option>Returns &amp; exchanges</option>
            <option>Sizing help</option>
            <option>Something else</option>
          </select>
        </div>
        <div class="form-group">
          <label for="cMessage">Message</label>
          <textarea id="cMessage" rows="5" placeholder="Write your message here…" required></textarea>
        </div>
        <button type="submit" class="btn">Send Message</button>
        <p id="contactMsg" class="contact-msg"></p>
      </form>
    </div>

    <aside class="contact-info">
      <div class="info-block">
        <h3>Email</h3>
        <p>hello@ulsterclothing.co.uk</p>
        <p class="note">Mon–Fri, we reply within 24 hours.</p>
      </div>
      <div class="info-block">
        <h3>Phone</h3>
        <p>+44 (0)28 1234 4567</p>
        <p class="note">Mon–Fri, 9am–5pm</p>
      </div>
      <div class="info-block">
        <h3>Address</h3>
        <p>Northland Rd<br /> Derry BT48 7JL<br /> Ireland</p>
      </div>
      <div class="info-block">
        <h3>Follow us</h3>
        <div class="social-links">
          <a href="#">Instagram</a>
          <a href="#">TikTok</a>
          <a href="#">Facebook</a>
        </div>
      </div>
    </aside>

  </div>

</div>

<?php include 'footer.php'; ?>

<script>
function handleContact(e) {
  e.preventDefault();
  var msg = document.getElementById('contactMsg');
  msg.textContent = "Message sent! We'll get back to you soon.";
  msg.style.color = 'var(--accent)';
  e.target.reset();
}
</script>

</body>
</html>
