<?php
require_once 'config/database.php';

$barangay = $_GET['barangay'] ?? '';
$year = intval($_GET['year'] ?? date('Y'));

if (empty($barangay)) {
    header('Location: summary_form.php?error=' . urlencode('Barangay is required'));
    exit;
}

$conn = getDBConnection();

// Get all households for the barangay
$stmt = $conn->prepare("SELECT * FROM household_profiles WHERE barangay = ?");
$stmt->bind_param("s", $barangay);
$stmt->execute();
$result = $stmt->get_result();
$households = $result->fetch_all(MYSQLI_ASSOC);

if (empty($households)) {
    $conn->close();
    header('Location: summary_form.php?error=' . urlencode('No households found for this barangay'));
    exit;
}

// Initialize summary data
$summary = [
    'barangay' => $barangay,
    'survey_year' => $year,
    'total_households' => count($households),
    'total_families' => 0,
    'total_population' => 0,
    'family_size' => ['1' => 0, '2_5' => 0, '6_7' => 0, '8_10' => 0, 'more_than_10' => 0],
    'age_groups' => [],
    'father_occupation' => array_fill(1, 11, 0),
    'father_education' => ['N' => 0, 'EU' => 0, 'EG' => 0, 'HU' => 0, 'HG' => 0, 'CU' => 0, 'CG' => 0, 'V' => 0, 'PG' => 0],
    'mother_occupation' => array_fill(1, 11, 0),
    'mother_education' => ['N' => 0, 'EU' => 0, 'EG' => 0, 'HU' => 0, 'HG' => 0, 'CU' => 0, 'CG' => 0, 'V' => 0, 'PG' => 0],
    'caregiver_occupation' => array_fill(1, 11, 0),
    'caregiver_education' => ['N' => 0, 'EU' => 0, 'EG' => 0, 'HU' => 0, 'HG' => 0, 'CU' => 0, 'CG' => 0, 'V' => 0, 'PG' => 0],
    'family_planning' => 0,
    'toilet' => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
    'water' => [1 => 0, 2 => 0],
    'food_production' => ['VG' => 0, 'FT' => 0, 'PL' => 0, 'FP' => 0, 'NA' => 0],
    'iodized_salt' => 0,
    'iron_fortified_rice' => 0
];

// Process each household
foreach ($households as $hh) {
    $summary['total_families'] += $hh['number_of_families'];
    $summary['total_population'] += $hh['number_of_members'];
    
    // Family size distribution
    $size = $hh['number_of_members'];
    if ($size == 1) $summary['family_size']['1']++;
    elseif ($size >= 2 && $size <= 5) $summary['family_size']['2_5']++;
    elseif ($size >= 6 && $size <= 7) $summary['family_size']['6_7']++;
    elseif ($size >= 8 && $size <= 10) $summary['family_size']['8_10']++;
    else $summary['family_size']['more_than_10']++;
    
    // Age groups
    $summary['age_groups']['newborn'] = ($summary['age_groups']['newborn'] ?? 0) + $hh['newborn_male'] + $hh['newborn_female'];
    $summary['age_groups']['infant'] = ($summary['age_groups']['infant'] ?? 0) + $hh['infant_male'] + $hh['infant_female'];
    $summary['age_groups']['underfive'] = ($summary['age_groups']['underfive'] ?? 0) + $hh['underfive_male'] + $hh['underfive_female'];
    $summary['age_groups']['children_5_9'] = ($summary['age_groups']['children_5_9'] ?? 0) + $hh['children_5_9_male'] + $hh['children_5_9_female'];
    $summary['age_groups']['adolescent'] = ($summary['age_groups']['adolescent'] ?? 0) + $hh['adolescent_male'] + $hh['adolescent_female'];
    $summary['age_groups']['pregnant'] = ($summary['age_groups']['pregnant'] ?? 0) + $hh['pregnant'];
    $summary['age_groups']['adolescent_pregnant'] = ($summary['age_groups']['adolescent_pregnant'] ?? 0) + $hh['adolescent_pregnant'];
    $summary['age_groups']['post_partum'] = ($summary['age_groups']['post_partum'] ?? 0) + $hh['post_partum'];
    $summary['age_groups']['women_15_49'] = ($summary['age_groups']['women_15_49'] ?? 0) + $hh['women_15_49_nonpregnant'];
    $summary['age_groups']['adult_20_59'] = ($summary['age_groups']['adult_20_59'] ?? 0) + $hh['adult_20_59_male'] + $hh['adult_20_59_female'];
    $summary['age_groups']['senior_citizen'] = ($summary['age_groups']['senior_citizen'] ?? 0) + $hh['senior_citizen_male'] + $hh['senior_citizen_female'];
    $summary['age_groups']['pwd'] = ($summary['age_groups']['pwd'] ?? 0) + $hh['pwd_male'] + $hh['pwd_female'];
    
    // Father
    if ($hh['father_occupation']) $summary['father_occupation'][$hh['father_occupation']]++;
    if ($hh['father_education']) $summary['father_education'][$hh['father_education']]++;
    
    // Mother
    if ($hh['mother_occupation']) $summary['mother_occupation'][$hh['mother_occupation']]++;
    if ($hh['mother_education']) $summary['mother_education'][$hh['mother_education']]++;
    
    // Caregiver
    if ($hh['caregiver_occupation']) $summary['caregiver_occupation'][$hh['caregiver_occupation']]++;
    if ($hh['caregiver_education']) $summary['caregiver_education'][$hh['caregiver_education']]++;
    
    // Practices
    if ($hh['family_planning'] == 'Yes') $summary['family_planning']++;
    $summary['toilet'][$hh['toilet_type']]++;
    $summary['water'][$hh['water_source']]++;
    if ($hh['food_production']) $summary['food_production'][$hh['food_production']]++;
    if ($hh['iodized_salt'] == 'Yes') $summary['iodized_salt']++;
    if ($hh['iron_fortified_rice'] == 'Yes') $summary['iron_fortified_rice']++;
}

// Redirect back to form with data in session
session_start();
$_SESSION['generated_summary'] = $summary;
$conn->close();
header('Location: summary_form.php?generated=1&barangay=' . urlencode($barangay) . '&year=' . $year);
exit;
?>
