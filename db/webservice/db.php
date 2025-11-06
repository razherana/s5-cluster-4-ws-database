<?php

require_once 'include/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  die('Invalid request method');
}

$server = $_GET['server'];
$query = $_GET['query'];
$database = $_GET['database'];

if (!isset($DATABASE_INFO[$server])) {
  die('Invalid database selection');
}

$db_info = $DATABASE_INFO[$server];
$conn = new mysqli($db_info['host'], $db_info['username'], $db_info['password'], $database);

if ($conn->connect_error) {
  die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query($query);

if (!$result) {
  die('Query failed: ' . $conn->error);
}

if ($result === true) {
  $conn->close();
  die('Query executed successfully. No results to display.');
}

$keys = $result->fetch_fields();
$rows = [];
while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
}

$result->close();
$conn->close();

function e($text)
{
  return htmlspecialchars($text);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Result for : "<?= e($query) ?>"</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
  <section class="container pt-4">
    <h1 class="mb-5">Result for : "<?= e($query) ?>"</h1>

    <div
      class="card border-primary">
      <div class="card-body">
        <h4 class="card-title mb-3">Database result in table HTML</h4>

        <div
          class="table-responsive">
          <table
            class="table table-hover table-bordered">
            <thead>
              <tr>
                <?php foreach ($keys as $key): ?>
                  <th scope="col"><?= e($key->name) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row): ?>
                <tr class="">
                  <?php foreach ($row as $cell): ?>
                    <td><?= e($cell) ?></td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</body>

</html>