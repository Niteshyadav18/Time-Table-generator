<?php
// Script to setup teacher accounts if they don't exist
include('includes/dbconnection.php');

echo "<h2>TTG Teacher Account Setup</h2>";

try {
    // Check if users table exists
    $checkTable = $dbh->query("SHOW TABLES LIKE 'users'");
    if ($checkTable->rowCount() == 0) {
        echo "<p style='color: red;'>❌ Users table doesn't exist. Creating it...</p>";
        
        // Create users table
        $createUsersTable = "CREATE TABLE IF NOT EXISTS `users` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(100) NOT NULL,
          `email` varchar(200) NOT NULL,
          `password_hash` varchar(255) NOT NULL,
          `role` enum('admin','teacher') NOT NULL,
          `teacher_id` int(11) DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT current_timestamp(),
          `last_login` timestamp NULL DEFAULT NULL,
          `is_active` tinyint(1) DEFAULT 1,
          PRIMARY KEY (`id`),
          UNIQUE KEY `username` (`username`),
          UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        $dbh->exec($createUsersTable);
        echo "<p style='color: green;'>✅ Users table created successfully!</p>";
    } else {
        echo "<p style='color: green;'>✅ Users table exists.</p>";
    }
    
    // Check if teacher accounts exist
    $checkTeachers = $dbh->query("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'");
    $teacherCount = $checkTeachers->fetch(PDO::FETCH_OBJ)->count;
    
    if ($teacherCount == 0) {
        echo "<p style='color: orange;'>⚠️ No teacher accounts found. Creating default accounts...</p>";
        
        // Get teachers from teachers table
        $getTeachers = $dbh->query("SELECT id, name FROM teachers LIMIT 5");
        $teachers = $getTeachers->fetchAll(PDO::FETCH_OBJ);
        
        if (count($teachers) > 0) {
            $password_hash = password_hash('teacher123', PASSWORD_DEFAULT);
            
            foreach ($teachers as $teacher) {
                // Create username from teacher name
                $name_parts = explode(' ', strtolower($teacher->name));
                $username = implode('.', $name_parts);
                $email = $username . '@college.edu';
                
                try {
                    $insertStmt = $dbh->prepare("INSERT INTO users (username, email, password_hash, role, teacher_id) VALUES (?, ?, ?, 'teacher', ?)");
                    $insertStmt->execute([$username, $email, $password_hash, $teacher->id]);
                    echo "<p style='color: green;'>✅ Created account: <strong>$username</strong> (Password: teacher123)</p>";
                } catch (PDOException $e) {
                    echo "<p style='color: red;'>❌ Error creating account for $username: " . $e->getMessage() . "</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>❌ No teachers found in teachers table. Please add teachers first.</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Found $teacherCount teacher accounts.</p>";
        
        // Show existing teacher accounts
        $getAccounts = $dbh->query("SELECT u.username, t.name FROM users u JOIN teachers t ON u.teacher_id = t.id WHERE u.role = 'teacher'");
        $accounts = $getAccounts->fetchAll(PDO::FETCH_OBJ);
        
        echo "<h3>Existing Teacher Accounts:</h3>";
        echo "<ul>";
        foreach ($accounts as $account) {
            echo "<li><strong>Username:</strong> {$account->username} | <strong>Teacher:</strong> {$account->name} | <strong>Password:</strong> teacher123</li>";
        }
        echo "</ul>";
    }
    
    echo "<hr>";
    echo "<h3>Login Information:</h3>";
    echo "<p><strong>Teacher Login URL:</strong> <a href='../teacher/login-modern.php'>../teacher/login-modern.php</a></p>";
    echo "<p><strong>Default Password:</strong> teacher123</p>";
    echo "<p><strong>Admin Login:</strong> admin / admin</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2 { color: #333; }
p { margin: 10px 0; }
ul { margin: 10px 0; }
li { margin: 5px 0; }
</style>
