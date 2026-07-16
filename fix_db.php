<?php

$dbPath = __DIR__ . '/database/database.sqlite';
$logFile = __DIR__ . '/fix_log.txt';

function logMsg($msg) {
    global $logFile;
    file_put_contents($logFile, date('Y-m-d H:i:s') . ": " . $msg . "\n", FILE_APPEND);
}

logMsg("Starting fix_db.php");

if (!file_exists($dbPath)) {
    logMsg("Database file found not found at: " . $dbPath);
    // Try to find it if not there?
    // Maybe check config? But cannot read config easily.
    // Let's assume standard Laravel path.
    exit;
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    logMsg("Connected to database.");

    // Check if table exists
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='activity_logs'");
    if ($stmt->fetch()) {
        logMsg("Table activity_logs already exists.");
    } else {
        logMsg("Table activity_logs does NOT exist. Creating...");
        
        $sql = 'CREATE TABLE "activity_logs" (
            "id" integer primary key autoincrement not null, 
            "user_id" integer, 
            "action" varchar not null, 
            "subject" varchar not null, 
            "description" text, 
            "ip_address" varchar, 
            "created_at" datetime, 
            "updated_at" datetime, 
            foreign key("user_id") references "users"("id") on delete set null
        )';
        
        $pdo->exec($sql);
        logMsg("Table created successfully.");
    }

} catch (PDOException $e) {
    logMsg("Error: " . $e->getMessage());
}
