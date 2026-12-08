<?php
/*
 * php/get_exclusive_members.php — API to fetch visible members directory
 */
header('Content-Type: application/json');
require_once 'db.php';

// Helper to compute initials
function getInitials($name) {
    $words = preg_split("/\s+/", trim($name));
    $initials = "";
    foreach ($words as $w) {
        if (isset($w[0])) {
            $initials .= strtoupper($w[0]);
        }
    }
    return substr($initials, 0, 2);
}

$members = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT id, member_name, business_name, business_category, message, picture_path FROM exclusive_members_list WHERE is_visible = 1 ORDER BY sort_order ASC, id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($rows as $row) {
            $row['initials'] = getInitials($row['member_name']);
            // Standardize picture path if exists
            if ($row['picture_path']) {
                // Remove relative path prefixes if saved in database to make it clean
                $row['picture_path'] = str_replace('../', '', $row['picture_path']);
            }
            $members[] = $row;
        }
    } catch (PDOException $e) {
        error_log("Failed to fetch exclusive members: " . $e->getMessage());
    }
}

// Fallback to mock exclusive members if database has no rows
if (empty($members)) {
    $mock_data = [
        [
            'id' => 1,
            'member_name' => 'Vikram Mehta',
            'business_name' => 'Mehta Steel Traders',
            'business_category' => 'Steel & Iron Manufacturing',
            'message' => 'Supplying premium structural steel, rebar, and custom metal fabrication solutions for industrial, commercial, and residential projects with top-tier compliance.',
            'picture_path' => null
        ],
        [
            'id' => 2,
            'member_name' => 'Ananya Sen',
            'business_name' => 'Sen & Associates',
            'business_category' => 'Corporate Legal Services',
            'message' => 'Providing comprehensive legal counsel, trademark registration, intellectual property protection, and corporate compliance services for high-growth enterprises.',
            'picture_path' => null
        ],
        [
            'id' => 3,
            'member_name' => 'Rajesh Singhal',
            'business_name' => 'Singhal Logistics',
            'business_category' => 'Supply Chain Solutions',
            'message' => 'Optimizing your business supply chain with temperature-controlled warehousing, interstate logistics, last-mile delivery network, and real-time transit tracking.',
            'picture_path' => null
        ],
        [
            'id' => 4,
            'member_name' => 'Priyanka Nair',
            'business_name' => 'Greenfield Architectures',
            'business_category' => 'Architecture & Interior Design',
            'message' => 'Creating sustainable architectural plans and modern interior layouts for commercial offices, co-working spaces, and high-end residential estates.',
            'picture_path' => null
        ],
        [
            'id' => 5,
            'member_name' => 'Aditya Goel',
            'business_name' => 'Goel Capital Advisors',
            'business_category' => 'Corporate Wealth Management',
            'message' => 'Designing strategic corporate investment portfolios, business tax planning strategies, and family business wealth transition management structures.',
            'picture_path' => null
        ]
    ];
    
    foreach ($mock_data as $mock) {
        $mock['initials'] = getInitials($mock['member_name']);
        $members[] = $mock;
    }
}

echo json_encode($members);
?>
