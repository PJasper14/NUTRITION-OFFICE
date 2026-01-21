<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: summary_form.php');
    exit;
}

$conn = getDBConnection();

// Build the insert query with all fields
$fields = [
    'barangay_nutrition_scholar', 'barangay', 'purok_block_street', 'survey_period', 'survey_year',
    'total_households', 'total_families', 'total_purok_block_street', 'total_population',
    'family_size_more_than_10', 'family_size_8_10', 'family_size_6_7', 'family_size_2_5', 'family_size_1',
    'pop_newborn', 'pop_infant', 'pop_underfive', 'pop_children_5_9', 'pop_adolescent',
    'pop_pregnant', 'pop_adolescent_pregnant', 'pop_post_partum', 'pop_women_15_49',
    'pop_adult_20_59', 'pop_senior_citizen', 'pop_pwd',
    'father_occupation_1', 'father_occupation_2', 'father_occupation_3', 'father_occupation_4',
    'father_occupation_5', 'father_occupation_6', 'father_occupation_7', 'father_occupation_8',
    'father_occupation_9', 'father_occupation_10', 'father_occupation_11',
    'father_edu_n', 'father_edu_eu', 'father_edu_eg', 'father_edu_hu', 'father_edu_hg',
    'father_edu_cu', 'father_edu_cg', 'father_edu_v', 'father_edu_pg',
    'mother_occupation_1', 'mother_occupation_2', 'mother_occupation_3', 'mother_occupation_4',
    'mother_occupation_5', 'mother_occupation_6', 'mother_occupation_7', 'mother_occupation_8',
    'mother_occupation_9', 'mother_occupation_10', 'mother_occupation_11',
    'mother_edu_n', 'mother_edu_eu', 'mother_edu_eg', 'mother_edu_hu', 'mother_edu_hg',
    'mother_edu_cu', 'mother_edu_cg', 'mother_edu_v', 'mother_edu_pg',
    'caregiver_occupation_1', 'caregiver_occupation_2', 'caregiver_occupation_3', 'caregiver_occupation_4',
    'caregiver_occupation_5', 'caregiver_occupation_6', 'caregiver_occupation_7', 'caregiver_occupation_8',
    'caregiver_occupation_9', 'caregiver_occupation_10', 'caregiver_occupation_11',
    'caregiver_edu_n', 'caregiver_edu_eu', 'caregiver_edu_eg', 'caregiver_edu_hu', 'caregiver_edu_hg',
    'caregiver_edu_cu', 'caregiver_edu_cg', 'caregiver_edu_v', 'caregiver_edu_pg',
    'total_family_planning', 'toilet_improved', 'toilet_shared', 'toilet_unimproved', 'toilet_open_defecation',
    'water_improved', 'water_unimproved',
    'food_production_vg', 'food_production_ft', 'food_production_pl', 'food_production_fp', 'food_production_none',
    'iodized_salt_count', 'iron_fortified_rice_count'
];

$placeholders = implode(',', array_fill(0, count($fields), '?'));
$fieldNames = implode(',', $fields);
$sql = "INSERT INTO survey_summaries ($fieldNames) VALUES ($placeholders)";

$stmt = $conn->prepare($sql);

// Build types and values
$types = '';
$values = [];
$stringFields = ['barangay_nutrition_scholar', 'barangay', 'purok_block_street', 'survey_period'];

foreach ($fields as $field) {
    if (in_array($field, $stringFields)) {
        $types .= 's';
        $values[] = $_POST[$field] ?? '';
    } else {
        $types .= 'i';
        $values[] = intval($_POST[$field] ?? 0);
    }
}

$stmt->bind_param($types, ...$values);

if ($stmt->execute()) {
    $conn->close();
    header('Location: summary_form.php?success=1');
    exit;
} else {
    $error = $stmt->error;
    $conn->close();
    header('Location: summary_form.php?error=' . urlencode($error));
    exit;
}
?>
