<?php
include "db.php";
$result = $conn->query("SELECT * FROM test_tabulka ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recenze PC Her</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/stars.css">
</head>
<body>
    <div class="container">
        <div class="form-card">
            <form method="POST" action="akce.php">
                <div class="form-row">
                    <div class="form-group">
                        <label>Jméno (přezdívka) *</label>
                        <input type="text" id="name" name="jmeno" required>
                    </div>
                    <div class="form-group">
                        <label>E-mail *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label>Název hry *</label>
                    <input type="text" id="game" name="nazev_hry" required>
                </div>

                <div class="form-main-hodnoceni">
                  <label>Hodnocení *</label>
                  <div class="stars">
                    <input type="radio" name="hodnoceni" id="star5" value="5" required>
                    <label for="star5">★</label>
                
                    <input type="radio" name="hodnoceni" id="star4" value="4">
                    <label for="star4">★</label>
                
                    <input type="radio" name="hodnoceni" id="star3" value="3">
                    <label for="star3">★</label>
                
                    <input type="radio" name="hodnoceni" id="star2" value="2">
                    <label for="star2">★</label>
                
                    <input type="radio" name="hodnoceni" id="star1" value="1">
                    <label for="star1">★</label>
                  </div>
                </div>

                <div class="form-group full-width">
                    <label>Text recenze *</label>
                    <textarea id="reviewText" rows="5" name="text_recenze" required placeholder="Co si o hře myslíte?"></textarea>
                </div>

                <div class="button-row">
                    <button type="submit" class="btn btn-submit">Odeslat recenzi</button>
                    <button type="reset" id="resetBtn" class="btn btn-clear">Vymazat</button>
                </div>
            </form>
        </div>

      <section class="reviews">
      
      <?php while ($row = $result->fetch_assoc()): ?>
      
        <div class="review-card">
      
          <div class="review-name">
            <?= htmlspecialchars($row["jmeno"]) ?>
          </div>
      
          <div class="review-game">
           <?= htmlspecialchars($row["nazev_hry"]) ?>
          </div>
      
          <div class="review-rating">
        <span>⭐ </span><?= htmlspecialchars($row["hodnoceni"]) ?><span>/5</span>
          </div>
      
          <div class="review-text">
            <?= nl2br(htmlspecialchars($row["text_recenze"])) ?>
          </div>
      
        </div>
      
      <?php endwhile; ?>
      
      </section>
            </div>
        </div>
    </div>
</body>
</html>