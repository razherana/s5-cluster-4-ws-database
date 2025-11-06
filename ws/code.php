<?php

function query($str, $get_res = true)
{
  $db = SessionHandlerCustom::connect_db();
  $query = $db->query($str);

  if (!$get_res)
    return $query;

  $result = $query->fetch_all(MYSQLI_ASSOC);
  $query->free();

  return $result;
}

class SessionHandlerCustom implements SessionHandlerInterface
{
  public static $DB = null;

  public static function connect_db(): mysqli
  {
    if (self::$DB === null) {
      self::$DB = mysqli_connect("host.docker.internal", "root", "root", "sessions", 3309);
    }
    return self::$DB;
  }

  public function open(string $path, string $name): bool
  {
    $db = self::connect_db();

    // Create sessions table if not exists
    $db->query("CREATE TABLE IF NOT EXISTS sessions (
      session_id VARCHAR(255) PRIMARY KEY,
      session_value TEXT,
      modified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    return true;
  }

  public function close(): bool
  {
    return true;
  }

  public function destroy(string $id): bool
  {
    return query("DELETE FROM sessions WHERE session_id = '$id'", false);
  }

  public function read(string $id): string|false
  {
    $result = query("SELECT * FROM sessions WHERE session_id = '$id'");
    if (count($result) <= 0)
      return "";

    return $result[0]['session_value'];
  }

  public function write(string $id, string $data): bool
  {
    $result = query("SELECT * FROM sessions WHERE session_id = '$id'");
    if (count($result) <= 0)
      return query("INSERT INTO sessions (session_id, session_value) VALUES ('$id', '$data')", false);
    return query("UPDATE sessions SET session_value='$data', modified_at=NOW() WHERE session_id='$id'", false);
  }

  public function gc(int $max_lifetime): int|false
  {
    return 1;
  }
}

session_set_save_handler(new SessionHandlerCustom());


session_start();

if (isset($_POST['nom'])) {
  $_SESSION['nom'] = $_POST['nom'];
  header("Location: .");
  exit;
}

if (isset($_SESSION['nom']))
  $nom = $_SESSION['nom'];
