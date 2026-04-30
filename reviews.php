<?php
session_start();
include 'db_connect.php';

$products_query = "SELECT product_id, product_name FROM products ORDER BY product_name ASC";
$products_result = mysqli_query($conn, $products_query);

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reviewer_name = trim($_POST['reviewer_name'] ?? '');
    $product_id = (int)($_POST['product_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = trim($_POST['review_text'] ?? '');

    if ($reviewer_name === "") {
        $error = "Please enter your name.";
    } elseif ($product_id <= 0) {
        $error = "Please select a product.";
    } elseif ($rating < 1 || $rating > 5) {
        $error = "Please select a rating before submitting your review.";
    } else {
        $name_parts = explode(" ", $reviewer_name, 2);
        $first_name = $name_parts[0];
        $last_name = $name_parts[1] ?? "Customer";
        $email = strtolower(str_replace(" ", ".", $reviewer_name)) . "@review.local";

        $customer_stmt = mysqli_prepare($conn, "
            INSERT INTO customers 
            (first_name, last_name, gender, address, city, postcode, country, email, phone_number)
            VALUES (?, ?, 'Other', 'Review customer', 'Belfast', 'BT1 1AA', 'UK', ?, '0000000000')
            ON DUPLICATE KEY UPDATE 
            first_name = VALUES(first_name), 
            last_name = VALUES(last_name)
        ");

        mysqli_stmt_bind_param($customer_stmt, "sss", $first_name, $last_name, $email);
        mysqli_stmt_execute($customer_stmt);

        $customer_id = mysqli_insert_id($conn);

        if ($customer_id == 0) {
            $find_customer = mysqli_prepare($conn, "SELECT customer_id FROM customers WHERE email = ? LIMIT 1");
            mysqli_stmt_bind_param($find_customer, "s", $email);
            mysqli_stmt_execute($find_customer);
            $customer_result = mysqli_stmt_get_result($find_customer);
            $customer = mysqli_fetch_assoc($customer_result);
            $customer_id = $customer['customer_id'];
        }

        $review_stmt = mysqli_prepare($conn, "
            INSERT INTO reviews (customer_id, product_id, review_text, review_date)
            VALUES (?, ?, ?, NOW())
        ");
        mysqli_stmt_bind_param($review_stmt, "iis", $customer_id, $product_id, $review_text);
        mysqli_stmt_execute($review_stmt);

        $appraisal_stmt = mysqli_prepare($conn, "
            INSERT INTO appraisals (customer_id, product_id, rating, date_rated)
            VALUES (?, ?, ?, NOW())
        ");
        mysqli_stmt_bind_param($appraisal_stmt, "iii", $customer_id, $product_id, $rating);
        mysqli_stmt_execute($appraisal_stmt);

        $message = "Thank you! Your review has been submitted.";
    }
}

$reviews_query = "
    SELECT 
        r.review_text,
        r.review_date,
        p.product_name,
        c.first_name,
        c.last_name,
        a.rating
    FROM reviews r
    JOIN products p ON r.product_id = p.product_id
    JOIN customers c ON r.customer_id = c.customer_id
    LEFT JOIN appraisals a 
        ON r.customer_id = a.customer_id 
        AND r.product_id = a.product_id
    ORDER BY r.review_date DESC
";

$reviews_result = mysqli_query($conn, $reviews_query);

$summary_query = "SELECT ROUND(AVG(rating),1) AS average_rating, COUNT(*) AS total_reviews FROM appraisals";
$summary_result = mysqli_query($conn, $summary_query);
$summary = mysqli_fetch_assoc($summary_result);

$average_rating = $summary['average_rating'] ?? 0;
$total_reviews = $summary['total_reviews'] ?? 0;

function showStars($rating) {
    $stars = "";
    for ($i = 1; $i <= 5; $i++) {
        $stars .= ($i <= $rating) ? "★" : "☆";
    }
    return $stars;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Reviews</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="reviews.css?v=3" />
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div class="page-title">
    <h1>Customer Reviews</h1>
    <p>What real customers have said about us.</p>
  </div>

  <?php if ($message !== ""): ?>
    <p style="background:#e8ffe8; padding:15px; border-radius:8px; margin-bottom:20px;">
      <?php echo htmlspecialchars($message); ?>
    </p>
  <?php endif; ?>

  <?php if ($error !== ""): ?>
    <p style="background:#ffe8e8; padding:15px; border-radius:8px; margin-bottom:20px;">
      <?php echo htmlspecialchars($error); ?>
    </p>
  <?php endif; ?>

  <div class="review-summary">
    <div class="summary-score">
      <span class="big-score"><?php echo htmlspecialchars($average_rating); ?></span>
      <div class="stars">★★★★★</div>
      <p>Based on <?php echo htmlspecialchars($total_reviews); ?> reviews</p>
    </div>

    <div class="summary-bars">
      <div class="bar-row">
        <span>5 ★</span>
        <div class="bar-track"><div class="bar-fill" style="width:72%"></div></div>
        <span>Most Popular</span>
      </div>
      <div class="bar-row">
        <span>4 ★</span>
        <div class="bar-track"><div class="bar-fill" style="width:18%"></div></div>
        <span></span>
      </div>
      <div class="bar-row">
        <span>3 ★</span>
        <div class="bar-track"><div class="bar-fill" style="width:6%"></div></div>
        <span></span>
      </div>
      <div class="bar-row">
        <span>2 ★</span>
        <div class="bar-track"><div class="bar-fill" style="width:2%"></div></div>
        <span></span>
      </div>
      <div class="bar-row">
        <span>1 ★</span>
        <div class="bar-track"><div class="bar-fill" style="width:1%"></div></div>
        <span></span>
      </div>
    </div>
  </div>

  <div class="reviews-list">

    <?php if (mysqli_num_rows($reviews_result) > 0): ?>

      <?php while ($review = mysqli_fetch_assoc($reviews_result)): ?>
        <div class="review-card">
          <div class="review-top">
            <div class="reviewer-avatar">
              <?php echo htmlspecialchars(substr($review['first_name'], 0, 1)); ?>
            </div>

            <div>
              <p class="reviewer-name">
                <?php echo htmlspecialchars($review['first_name'] . " " . substr($review['last_name'], 0, 1) . "."); ?>
              </p>
              <p class="review-date">
                <?php echo date("F Y", strtotime($review['review_date'])); ?>
              </p>
            </div>

            <div class="review-stars">
              <?php echo showStars((int)$review['rating']); ?>
            </div>
          </div>

          <p class="review-product">
            <?php echo htmlspecialchars($review['product_name']); ?>
          </p>

          <p class="review-text">
            <?php echo htmlspecialchars($review['review_text']); ?>
          </p>
        </div>
      <?php endwhile; ?>

    <?php else: ?>

      <p>No reviews have been added yet.</p>

    <?php endif; ?>

  </div>

  <div class="leave-review">
    <h2>Leave a Review</h2>
    <p>Bought something from us? We'd love to hear what you think.</p>

    <form method="POST">

      <div class="form-row">
        <div class="form-group">
          <label for="rName">Your Name</label>
          <input type="text" id="rName" name="reviewer_name" placeholder="e.g. Sarah M." required />
        </div>

        <div class="form-group">
          <label for="rProduct">Product</label>
          <select id="rProduct" name="product_id" required>
            <option value="">Select a product</option>
            <?php while ($product_row = mysqli_fetch_assoc($products_result)): ?>
              <option value="<?php echo $product_row['product_id']; ?>">
                <?php echo htmlspecialchars($product_row['product_name']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Rating</label>

        <div class="star-picker" id="starPicker">
          <span onclick="setRating(1)">★</span>
          <span onclick="setRating(2)">★</span>
          <span onclick="setRating(3)">★</span>
          <span onclick="setRating(4)">★</span>
          <span onclick="setRating(5)">★</span>
        </div>

        <input type="hidden" id="rRating" name="rating" value="0" />
      </div>

      <div class="form-group">
        <label for="rText">Your Review</label>
        <textarea id="rText" name="review_text" rows="4" placeholder="What did you think?" required></textarea>
      </div>

      <button type="submit" class="btn">Submit Review</button>
    </form>
  </div>

</div>

<?php include 'footer.php'; ?>

<script>
var rating = 0;

function setRating(value) {
  rating = value;
  document.getElementById('rRating').value = value;

  var stars = document.querySelectorAll('#starPicker span');

  stars.forEach(function(star, i) {
    star.classList.toggle('selected', i < value);
  });
}
</script>

</body>
</html>