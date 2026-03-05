<?php
// generate_test_data_sql.php
// Run this script to generate SQL INSERT statements for 1000+ test records.
// Names are realistic (no numbers) except for rare duplicates which get a numeric suffix.

header('Content-Type: text/plain; charset=utf-8');

// Configuration
$totalUsers = 1000;
$totalPosts = 1000;
$totalComments = 2000;
$totalStatuses = 1500;
$officersPerPosition = 2; // 10 officers total

$positions = ['President', 'VP', 'Secretary', 'Treasurer', 'Auditor'];

// Expanded name lists (20 first, 20 last = 400 combos)
$firstNames = [
    'John', 'Jane', 'Michael', 'Sarah', 'David', 'Maria', 'James', 'Patricia',
    'Robert', 'Linda', 'William', 'Elizabeth', 'Joseph', 'Jennifer', 'Thomas',
    'Susan', 'Charles', 'Jessica', 'Christopher', 'Mary', 'Daniel', 'Karen',
    'Matthew', 'Nancy', 'Anthony', 'Lisa', 'Donald', 'Betty', 'Mark', 'Helen',
    'Paul', 'Sandra', 'Steven', 'Donna', 'Andrew', 'Carol', 'Kenneth', 'Ruth',
    'Joshua', 'Sharon'
];
$lastNames = [
    'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
    'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson',
    'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson',
    'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson',
    'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen',
    'Hill', 'Flores'
];

$genders = ['Male', 'Female'];

// Helper to generate random date
function randomDate($start, $end) {
    $timestamp = mt_rand(strtotime($start), strtotime($end));
    return date('Y-m-d H:i:s', $timestamp);
}

// Start output
echo "-- ===========================================\n";
echo "-- STRESS TEST DATA FOR SABAY ORGANIZATION\n";
echo "-- Generated on " . date('Y-m-d H:i:s') . "\n";
echo "-- ===========================================\n\n";
echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

// 1. Insert positions
echo "-- 1. Insert positions\n";
foreach ($positions as $title) {
    $title_esc = addslashes($title);
    echo "INSERT INTO positions (title) VALUES ('$title_esc');\n";
}
echo "\n";

// 2. Insert users (including officers)
echo "-- 2. Insert $totalUsers users\n";
$usedNames = [];
$officerCount = 0;

for ($i = 1; $i <= $totalUsers; $i++) {
    // Generate unique realistic name
    do {
        $first = $firstNames[array_rand($firstNames)];
        $last = $lastNames[array_rand($lastNames)];
        $full_name = $first . ' ' . $last;
        if (isset($usedNames[$full_name])) {
            $usedNames[$full_name]++;
            $full_name .= ' ' . $usedNames[$full_name];
        } else {
            $usedNames[$full_name] = 1;
            break;
        }
    } while (true);

    $email = strtolower(str_replace(' ', '.', $full_name)) . $i . '@test.com';
    $gender = $genders[array_rand($genders)];
    $birth_date = date('Y-m-d', strtotime('-' . rand(18, 70) . ' years'));
    $password = 'password123';
    $activation_token = bin2hex(random_bytes(16));
    $is_activated = 1;
    $role = 'user';
    if ($i <= $officersPerPosition * count($positions)) {
        $role = 'officer';
        $officerCount++;
    } elseif ($i == $totalUsers) {
        $role = 'admin';
    }
    $created_at = randomDate('-2 years', 'now');

    $full_name_esc = addslashes($full_name);
    $email_esc = addslashes($email);
    $birth_date_esc = $birth_date;
    $password_esc = addslashes($password);
    $token_esc = addslashes($activation_token);
    $created_at_esc = $created_at;

    echo "INSERT INTO users (full_name, email, gender, birth_date, password, activation_token, is_activated, role, created_at) VALUES ('$full_name_esc', '$email_esc', '$gender', '$birth_date_esc', '$password_esc', '$token_esc', $is_activated, '$role', '$created_at_esc');\n";
}
echo "\n";

// 3. Insert officer_details
echo "-- 3. Insert officer details\n";
$positionIds = [1,2,3,4,5]; // assuming order from positions table
for ($i = 1; $i <= $officerCount; $i++) {
    $userId = $i;
    $posIndex = ($i - 1) % count($positions);
    $positionId = $positionIds[$posIndex];
    $term_start = date('Y-m-d', strtotime('-1 year'));
    $term_end = date('Y-m-d', strtotime('+2 years'));
    echo "INSERT INTO officer_details (user_id, position_id, term_start, term_end) VALUES ($userId, $positionId, '$term_start', '$term_end');\n";
}
echo "\n";

// 4. Insert posts
echo "-- 4. Insert $totalPosts posts\n";
$tags = ['Drainage','Waste','Road Issue','Street Light','Other'];
for ($i = 1; $i <= $totalPosts; $i++) {
    $userId = rand(1, $totalUsers);
    $content = "This is test post number $i. " . str_repeat("Lorem ipsum dolor sit amet. ", rand(1, 5));
    $tag = $tags[array_rand($tags)];
    $image = 'NULL';
    $created_at = randomDate('-1 year', 'now');

    $content_esc = addslashes($content);
    $tag_esc = addslashes($tag);
    $created_at_esc = $created_at;

    echo "INSERT INTO posts (user_id, content, tag, image, created_at) VALUES ($userId, '$content_esc', '$tag_esc', $image, '$created_at_esc');\n";
}
echo "\n";

// 5. Insert comments
echo "-- 5. Insert $totalComments comments\n";
for ($i = 1; $i <= $totalComments; $i++) {
    $postId = rand(1, $totalPosts);
    $userId = rand(1, $totalUsers);
    $content = "Comment number $i. " . str_repeat("Great post! ", rand(1, 3));
    $created_at = randomDate('-1 month', 'now');

    $content_esc = addslashes($content);
    $created_at_esc = $created_at;

    echo "INSERT INTO comments (post_id, user_id, content, created_at) VALUES ($postId, $userId, '$content_esc', '$created_at_esc');\n";
}
echo "\n";

// 6. Insert issue status history
echo "-- 6. Insert $totalStatuses status updates\n";
$statusOptions = ['Pending','In Progress','Resolved'];
for ($i = 1; $i <= $totalStatuses; $i++) {
    $postId = rand(1, $totalPosts);
    $status = $statusOptions[array_rand($statusOptions)];
    $progress_note = "Update $i: " . str_repeat("Working on it. ", rand(1, 3));
    $updated_by = rand(1, $totalUsers);
    $updated_at = randomDate('-1 month', 'now');

    $note_esc = addslashes($progress_note);
    $updated_at_esc = $updated_at;

    echo "INSERT INTO issue_status_history (post_id, status, progress_note, updated_by, updated_at) VALUES ($postId, '$status', '$note_esc', $updated_by, '$updated_at_esc');\n";
}
echo "\n";

echo "SET FOREIGN_KEY_CHECKS = 1;\n";
echo "\n-- Done.\n";
?>