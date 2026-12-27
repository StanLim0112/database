<?php

// Message for error
$message = '';

// High score and Qualifying results
$highScores = [];
$qualifyingResults = [];

$qualifyingScore = 70;
// Write the connection and the two reads of the reports here, before the HTML.
// Use 'YOUR_PASSWORD' in place of your MySQL password in the copy that you submit.
try {
  $db = new PDO(
    'mysql:host=127.0.0.1;dbname=competition_results;charset=utf8mb4',
    'root',
    '0193'
  );
  // High score (Still used prepare for better remembering compared to query)
  $highStatement = $db->prepare('SELECT * FROM results ORDER BY final_score DESC, card_num ASC LIMIT 5');
  $highStatement->execute();
  $highScores = $highStatement->fetchAll(PDO::FETCH_ASSOC);
  // Qualifying result
  $qualifyingStatement = $db->prepare('SELECT * FROM results WHERE final_score >= :qualifyingScore ORDER BY card_num ASC');
  $qualifyingStatement->execute(['qualifyingScore' => $qualifyingScore]);
  $qualifyingResults = $qualifyingStatement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $error) {
  error_log($error->getMessage());
  $message = 'The results are not available right now.';
}

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Competition results</title>
  <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<body class="bg-light">
  <main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="mb-0">Competition results</h1>
      <a href="register.php" class="btn btn-dark">Create an account</a>
    </div>

    <section class="card mb-4">
      <div class="card-body">
        <h2 class="h4">Highest scores</h2>
        <!-- <p>Up to five results. Equal scores: the smaller card number first.</p> -->
        <!-- The highest-scores table, or its empty message, goes here. -->
        <?php if ($message !== ''): ?>
          <p class="alert alert-danger"><?= $message ?></p>
        <?php elseif ($highScores === []): ?>
          <p>No results yet.</p>
        <?php else: ?>
          <table class="table">
            <thead>
              <tr>
                <th>Card Number</th>
                <th>Name</th>
                <th>Score</th>
              </tr>
            </thead>
            <tbody>
              <!-- htmlspecialchars((string) $highScore['name']) is another way to write it -->
              <?php foreach ($highScores as $highScore): ?>
                <tr>
                  <td><?= htmlspecialchars($highScore['card_num']) ?></td>
                  <td><?= htmlspecialchars($highScore['name']) ?></td>
                  <td><?= htmlspecialchars($highScore['final_score']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </section>
    <section class="card">
      <div class="card-body">
        <h2 class="h4">Qualifying results: 70 or more</h2>
        <!-- <p>Every qualifying result, in the order of the card number.</p> -->
        <!-- The qualifying table, or its empty message, goes here. -->
        <?php if ($message !== ''): ?>
          <p class="alert alert-danger"><?= $message ?></p>
        <?php elseif ($qualifyingResults === []): ?>
          <p>No qualifying results.</p>
        <?php else: ?>
          <table class="table">
            <thead>
              <tr>
                <th>Card Number</th>
                <th>Name</th>
                <th>Score</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($qualifyingResults as $qualifyingResult): ?>
                <tr>
                  <td><?= htmlspecialchars($qualifyingResult['card_num']) ?></td>
                  <td><?= htmlspecialchars($qualifyingResult['name']) ?></td>
                  <td><?= htmlspecialchars($qualifyingResult['final_score']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </section>
  </main>
</body>

</html>