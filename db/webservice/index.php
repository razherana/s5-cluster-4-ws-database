<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <title>Test Databases</title>
</head>

<body>
  <section class="container pt-4">
    <h1 class="mb-5">Test databases with queries and show them into tables</h1>

    <div
      class="card border-primary">
      <div class="card-body">
        <h4 class="card-title">Test database</h4>
        <p class="card-text">
          Select the database you want to test and click on "Send" button.
        </p>

        <form action="db.php">
          <div class="mb-3">
            <label for="server" class="form-label">Select Server</label>
            <select
              class="form-select"
              name="server"
              id="server">
              <option selected value="1">Server 1</option>
              <option value="2">Server 2</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="database" class="form-label">Database</label>
            <input
              type="text"
              class="form-control"
              name="database"
              id="database"
              aria-describedby="tableId"
              placeholder="Enter database name" />
          </div>

          <div class="mb-3">
            <label for="query" class="form-label">Query</label>
            <input
              type="text"
              class="form-control"
              name="query"
              id="query"
              aria-describedby="queryId"
              placeholder="SELECT * FROM ..." />
          </div>

          <button
            type="submit"
            class="btn btn-primary">
            Send
          </button>
        </form>
      </div>
    </div>
  </section>
</body>

</html>