<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – About</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="about.css" />
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div class="page-title">
    <h1>About Us</h1>
    <p>A small brand from Ireland.</p>
  </div>

  <div class="about-section">
    <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=600&q=80" alt="Clothes on a rail" />
    <div class="about-text">
      <h2>How it started</h2>
      <p>Ulster Clothing started in 2025 between two friends who were tired of clothes that fell apart after three washes. We wanted basics that actually lasted — the kind of thing you throw on every day and never have to think about.</p>
      <p>We're still a small team based in Derry. Everything we sell is chosen carefully. If we wouldn't wear it ourselves, it doesn't go on the site.</p>
    </div>
  </div>

  <div class="values">
    <h2>What we care about</h2>
    <div class="values-grid">
      <div class="value-item">
        <h3>Quality</h3>
        <p>We'd rather sell one good jacket than five bad ones. Every piece is picked for how it wears and washes.</p>
      </div>
      <div class="value-item">
        <h3>Sustainability</h3>
        <p>We use recycled packaging and work with suppliers who treat their workers fairly. We're not perfect, but we're trying.</p>
      </div>
      <div class="value-item">
        <h3>Real sizing</h3>
        <p>Our clothes go from XS to 3XL. Our photos use models of different sizes too — because clothes should be for everyone.</p>
      </div>
    </div>
  </div>

  <div class="team">
    <h2>The team</h2>
    <div class="team-grid">
      <div class="team-card">
        <img src="https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/no-profile-picture-icon.png" alt="Ellen Garvey" />
        <h3>Ellen Garvey</h3>
        <p class="role">Co-Founder</p>
        <p>Studied textile design in Derry. Picks all the fabrics.</p>
      </div>
      <div class="team-card">
        <img src="https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/no-profile-picture-icon.png" alt="Jenna Curran" />
        <h3>Jenna Curran</h3>
        <p class="role">Co-Founder</p>
        <p>Handles operations, shipping, and everything Ellen forgets to do.</p>
      </div>
      <div class="team-card">
        <img src="https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/no-profile-picture-icon.png" alt="Leah McConnell" />
        <h3>Leah McConnell</h3>
        <p class="role">Designer</p>
        <p>Responsible for why our basics actually look good.</p>
      </div>
      <div class="team-card">
        <img src="https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/no-profile-picture-icon.png" alt="Jamie Graham" />
        <h3>Jamie Graham</h3>
        <p class="role">Designer</p>
        <p>Joined in 2026. Obsesses over fit.</p>
      </div>
      <div class="team-card">
        <img src="https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/no-profile-picture-icon.png" alt="Omar Ghannam" />
        <h3>Omar Ghannam</h3>
        <p class="role">Designer</p>
        <p>Drinks too much coffee.</p>
      </div>
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
