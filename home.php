<?php
// ============================================================
// TASK 01 - Member Directory
// ============================================================

// Task 1: Create associative array of 5 members
$members = [
    [
        "name" => "Yousef Al-Masri",
        "role" => "Developer",
        "skills" => ["PHP", "MySQL", "JavaScript", "Laravel"],
        "image_url" => "https://i.pravatar.cc/150?img=1"
    ],
    [
        "name" => "Huda Al-Sharif",
        "role" => "Designer",
        "skills" => ["Figma", "Adobe XD", "Photoshop", "UI/UX"],
        "image_url" => "https://i.pravatar.cc/150?img=5"
    ],
    [
        "name" => "Kamal Abu Odeh",
        "role" => "Manager",
        "skills" => ["Leadership", "Agile", "Scrum", "Project Management"],
        "image_url" => "https://i.pravatar.cc/150?img=3"
    ],
    [
        "name" => "Nadia Al-Helou",
        "role" => "Analyst",
        "skills" => ["Python", "Data Analysis", "SQL", "Tableau"],
        "image_url" => "https://i.pravatar.cc/150?img=10"
    ],
    [
        "name" => "Rami Al-Dahdouh",
        "role" => "Tester",
        "skills" => ["Selenium", "JUnit", "Cypress", "Postman"],
        "image_url" => "https://i.pravatar.cc/150?img=12"
    ]
];

// Task 4: Function to get color based on role
function roleColor(string $role): string {
    return match($role) {
        "Developer" => "#e74c3c",
        "Designer"  => "#e67e22",
        "Manager"   => "#2ecc71",
        "Analyst"   => "#3498db",
        "Tester"    => "#9b59b6",
        default     => "#757575",
    };
}

// Task 2: displayProfile() function that returns HTML
function displayProfile(array $member): string {
    $name = htmlspecialchars($member['name']);
    $role = htmlspecialchars($member['role']);
    $image = htmlspecialchars($member['image_url']);
    $color = roleColor($role);
    $skillsList = implode(', ', $member['skills']);
    
    return <<<HTML
    <div class="member-card" style="border-top: 5px solid {$color};">
        <div class="card-header" style="background: {$color}22;">
            <img src="{$image}" alt="{$name}" class="avatar" />
            <h2 class="member-name">{$name}</h2>
            <span class="role-badge" style="background: {$color};">
                {$role}
            </span>
        </div>
        <div class="card-body">
            <p class="skills-label">🛠️ Skills</p>
            <p class="skills-list">{$skillsList}</p>
        </div>
    </div>
    HTML;
}

// Task 6: Handle search filtering
$searchQuery = $_GET['search'] ?? '';

if (!empty($searchQuery)) {
    $filteredMembers = array_filter($members, function($member) use ($searchQuery) {
        return stripos($member['name'], $searchQuery) !== false;
    });
} else {
    $filteredMembers = $members;
}

// Task 5: Show total count and current date
$totalMembers = count($members);
$filteredCount = count($filteredMembers);
$currentDate = date("F j, Y");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Member Directory</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #f5f7fa 0%, #e9edf5 100%);
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .app-wrapper {
            max-width: 1200px;
            width: 100%;
        }

        .app-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .app-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1a2634;
            letter-spacing: -0.5px;
        }

        .app-header .sub {
            font-size: 16px;
            color: #5b6f82;
            margin-top: 6px;
        }

        .stats-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 16px 24px;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            margin-bottom: 28px;
            gap: 12px;
        }

        .stats-bar .stats-left {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .stats-bar .stat-item {
            display: flex;
            align-items: baseline;
            gap: 6px;
        }

        .stats-bar .stat-item .label {
            font-size: 14px;
            font-weight: 500;
            color: #5b6f82;
        }

        .stats-bar .stat-item .number {
            font-size: 22px;
            font-weight: 700;
            color: #1a2634;
        }

        .stats-bar .stat-item .date {
            font-size: 15px;
            color: #3a4a5a;
            font-weight: 500;
        }

        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .search-form input[type="text"] {
            padding: 10px 18px;
            border: 1.5px solid #dce2ec;
            border-radius: 40px;
            font-size: 15px;
            outline: none;
            width: 200px;
            transition: 0.25s;
            background: #f8fafc;
        }

        .search-form input[type="text"]:focus {
            border-color: #7c4dff;
            box-shadow: 0 0 0 4px rgba(124, 77, 255, 0.12);
            background: #ffffff;
        }

        .search-form button {
            padding: 10px 24px;
            border: none;
            border-radius: 40px;
            background: #1a2634;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        .search-form button:hover {
            background: #2c3d4f;
        }

        .search-form .clear-btn {
            background: #e9edf5;
            color: #3a4a5a;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 15px;
            transition: 0.2s;
        }

        .search-form .clear-btn:hover {
            background: #d5dce8;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }

        .member-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .member-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(0,0,0,0.10);
        }

        .member-card .card-header {
            padding: 28px 20px 20px;
            text-align: center;
        }

        .member-card .avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 12px;
        }

        .member-card .member-name {
            font-size: 20px;
            font-weight: 700;
            color: #1a2634;
            margin-bottom: 6px;
        }

        .member-card .role-badge {
            display: inline-block;
            padding: 4px 18px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: 0.3px;
        }

        .member-card .card-body {
            padding: 16px 20px 24px;
            border-top: 1px solid #f0f3f8;
        }

        .member-card .skills-label {
            font-size: 13px;
            font-weight: 600;
            color: #5b6f82;
            margin-bottom: 6px;
        }

        .member-card .skills-list {
            font-size: 15px;
            color: #1a2634;
            line-height: 1.5;
        }

        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            background: #ffffff;
            border-radius: 24px;
            color: #5b6f82;
            font-size: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }

        @media (max-width: 700px) {
            .stats-bar {
                flex-direction: column;
                align-items: stretch;
            }
            .stats-bar .stats-left {
                justify-content: center;
            }
            .search-form {
                justify-content: center;
                flex-wrap: wrap;
            }
            .search-form input[type="text"] {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .app-header h1 {
                font-size: 26px;
            }
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="app-wrapper">

    <div class="app-header">
        <h1>👤 Member Directory</h1>
        <p class="sub">Task 01 — Week 11 | Web Development 1</p>
    </div>

    <div class="stats-bar">
        <div class="stats-left">
            <div class="stat-item">
                <span class="label">👥 Total People</span>
                <span class="number"><?php echo $totalMembers; ?></span>
            </div>
            <?php if (!empty($searchQuery)): ?>
            <div class="stat-item">
                <span class="label">🔍 Filtered</span>
                <span class="number"><?php echo $filteredCount; ?></span>
            </div>
            <?php endif; ?>
            <div class="stat-item">
                <span class="label">📅</span>
                <span class="date"><?php echo $currentDate; ?></span>
            </div>
        </div>

        <form class="search-form" method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Find a member..."
                value="<?php echo htmlspecialchars($searchQuery); ?>"
            />
            <button type="submit">🔍 Search</button>
            <?php if (!empty($searchQuery)): ?>
            <a href="?" class="clear-btn">✕ Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="cards-grid">
        <?php if (count($filteredMembers) > 0): ?>
            <?php foreach ($filteredMembers as $member): ?>
                <?php echo displayProfile($member); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <span style="font-size: 40px; display: block; margin-bottom: 12px;">🔍</span>
                No members found matching "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>