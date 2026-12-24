<?php
function get_db() {
  static $pdo = null;
  if ($pdo !== null) return $pdo;
  try {
    $dbHost = getenv('DB_HOST');
    if (!$dbHost && getenv('VERCEL')) {
      return null;
    }
    $dbHost = $dbHost ?: '127.0.0.1';
    $dbPort = getenv('DB_PORT') ?: '3306';
    $dbName = getenv('DB_NAME') ?: 'saraswati_db';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

    $pdo = new PDO("mysql:host={$dbHost};port={$dbPort};charset=utf8mb4", $dbUser, $dbPass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_TIMEOUT => 3,
    ]);
    if ($dbHost === '127.0.0.1' || $dbHost === 'localhost') {
      $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
    $pdo->exec("USE `{$dbName}`");
    $pdo->exec("CREATE TABLE IF NOT EXISTS `site_settings` (
      `setting_key` VARCHAR(100) PRIMARY KEY,
      `setting_value` LONGTEXT NOT NULL,
      `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS `scholarship_registrations` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `registration_id` VARCHAR(50) NOT NULL,
      `student_name` VARCHAR(150) NOT NULL,
      `father_name` VARCHAR(150) NOT NULL,
      `phone` VARCHAR(30) NOT NULL,
      `email` VARCHAR(150) DEFAULT '',
      `school_name` VARCHAR(200) DEFAULT '',
      `stream` VARCHAR(100) DEFAULT '',
      `competition` VARCHAR(200) NOT NULL,
      `amount_paid` INT DEFAULT 200,
      `razorpay_payment_id` VARCHAR(100) DEFAULT '',
      `status` VARCHAR(50) DEFAULT 'Confirmed',
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS `contacts` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(150) NOT NULL,
      `email` VARCHAR(150) DEFAULT '',
      `phone` VARCHAR(30) DEFAULT '',
      `subject` VARCHAR(200) DEFAULT '',
      `message` TEXT,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admissions` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `student_name` VARCHAR(150) NOT NULL,
      `parent_name` VARCHAR(150) DEFAULT '',
      `phone` VARCHAR(30) DEFAULT '',
      `email` VARCHAR(150) DEFAULT '',
      `grade_applying_for` VARCHAR(100) DEFAULT '',
      `previous_school` VARCHAR(200) DEFAULT '',
      `address` TEXT,
      `status` VARCHAR(50) DEFAULT 'Pending',
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    return $pdo;
  } catch (Exception $e) {
    return null;
  }
}

function safe_json_read($path) {
  if (!file_exists($path)) return null;
  $raw = file_get_contents($path);
  $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
  $decoded = json_decode($raw, true);
  return is_array($decoded) ? $decoded : null;
}

function db_get_site_data($jsonFallbackPath) {
  $pdo = get_db();
  if ($pdo) {
    try {
      $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'site_data'");
      $stmt->execute();
      $row = $stmt->fetch();
      if ($row && !empty($row['setting_value'])) {
        $decoded = json_decode($row['setting_value'], true);
        if (is_array($decoded)) return $decoded;
      }
      $fromJson = safe_json_read($jsonFallbackPath);
      if (is_array($fromJson)) {
        db_save_site_data($fromJson, $jsonFallbackPath);
        return $fromJson;
      }
    } catch (Exception $e) {
      // Fallback to JSON
    }
  }
  return safe_json_read($jsonFallbackPath) ?: [];
}

function db_save_site_data($data, $jsonFallbackPath) {
  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
  if ($json !== false) {
    @file_put_contents($jsonFallbackPath, $json);
    $pdo = get_db();
    if ($pdo) {
      try {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('site_data', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute([$json]);
      } catch (Throwable $e) {
        // Keep JSON backup even if DB write fails
      }
    }
  }
}

$pdo = get_db();
