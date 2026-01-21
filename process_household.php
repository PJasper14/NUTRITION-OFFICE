<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: household_form.php');
    exit;
}

$conn = getDBConnection();

// Calculate total members
$total_members = 0;
$age_fields = [
    'newborn_male', 'newborn_female',
    'infant_male', 'infant_female',
    'underfive_male', 'underfive_female',
    'children_5_9_male', 'children_5_9_female',
    'adolescent_male', 'adolescent_female',
    'pregnant', 'adolescent_pregnant', 'post_partum',
    'women_15_49_nonpregnant',
    'adult_20_59_male', 'adult_20_59_female',
    'senior_citizen_male', 'senior_citizen_female',
    'pwd_male', 'pwd_female'
];

foreach ($age_fields as $field) {
    $total_members += intval($_POST[$field] ?? 0);
}

// Prepare and execute insert statement
$stmt = $conn->prepare("INSERT INTO household_profiles (
    household_number, purok_sito, barangay, municipality_city, province,
    number_of_families, number_of_members, nhts_household, indigenous_group,
    newborn_male, newborn_female, infant_male, infant_female,
    underfive_male, underfive_female, children_5_9_male, children_5_9_female,
    adolescent_male, adolescent_female, pregnant, adolescent_pregnant,
    post_partum, women_15_49_nonpregnant, adult_20_59_male, adult_20_59_female,
    senior_citizen_male, senior_citizen_female, pwd_male, pwd_female,
    father_name, father_occupation, father_education,
    mother_name, mother_occupation, mother_education,
    caregiver_name, caregiver_occupation, caregiver_education,
    family_planning, toilet_type, water_source, food_production,
    iodized_salt, iron_fortified_rice
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssiisssssssssssssssssssssssssssssssssssssss",
    $_POST['household_number'],
    $_POST['purok_sito'] ?? null,
    $_POST['barangay'],
    $_POST['municipality_city'] ?? 'CABUYAO',
    $_POST['province'] ?? 'Laguna',
    intval($_POST['number_of_families'] ?? 1),
    $total_members,
    $_POST['nhts_household'] ?? '3-Non-NHTS',
    $_POST['indigenous_group'] ?? '2-Non-IP',
    intval($_POST['newborn_male'] ?? 0),
    intval($_POST['newborn_female'] ?? 0),
    intval($_POST['infant_male'] ?? 0),
    intval($_POST['infant_female'] ?? 0),
    intval($_POST['underfive_male'] ?? 0),
    intval($_POST['underfive_female'] ?? 0),
    intval($_POST['children_5_9_male'] ?? 0),
    intval($_POST['children_5_9_female'] ?? 0),
    intval($_POST['adolescent_male'] ?? 0),
    intval($_POST['adolescent_female'] ?? 0),
    intval($_POST['pregnant'] ?? 0),
    intval($_POST['adolescent_pregnant'] ?? 0),
    intval($_POST['post_partum'] ?? 0),
    intval($_POST['women_15_49_nonpregnant'] ?? 0),
    intval($_POST['adult_20_59_male'] ?? 0),
    intval($_POST['adult_20_59_female'] ?? 0),
    intval($_POST['senior_citizen_male'] ?? 0),
    intval($_POST['senior_citizen_female'] ?? 0),
    intval($_POST['pwd_male'] ?? 0),
    intval($_POST['pwd_female'] ?? 0),
    $_POST['father_name'] ?? null,
    !empty($_POST['father_occupation']) ? intval($_POST['father_occupation']) : null,
    $_POST['father_education'] ?? null,
    $_POST['mother_name'] ?? null,
    !empty($_POST['mother_occupation']) ? intval($_POST['mother_occupation']) : null,
    $_POST['mother_education'] ?? null,
    $_POST['caregiver_name'] ?? null,
    !empty($_POST['caregiver_occupation']) ? intval($_POST['caregiver_occupation']) : null,
    $_POST['caregiver_education'] ?? null,
    $_POST['family_planning'] ?? 'No',
    intval($_POST['toilet_type'] ?? 1),
    intval($_POST['water_source'] ?? 1),
    $_POST['food_production'] ?? 'NA',
    $_POST['iodized_salt'] ?? 'No',
    $_POST['iron_fortified_rice'] ?? 'No'
);

if ($stmt->execute()) {
    $conn->close();
    header('Location: household_form.php?success=1');
    exit;
} else {
    $error = $stmt->error;
    $conn->close();
    header('Location: household_form.php?error=' . urlencode($error));
    exit;
}
?>
