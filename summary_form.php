<?php
require_once 'config/database.php';
session_start();
$pageTitle = 'Family Profile Survey Summary';
include 'includes/header.php';

$message = '';
$messageType = '';

if (isset($_GET['success'])) {
    $message = 'Survey summary saved successfully!';
    $messageType = 'success';
}

if (isset($_GET['error'])) {
    $message = htmlspecialchars($_GET['error']);
    $messageType = 'error';
}

// Handle auto-generated data
$generated_data = null;
if (isset($_GET['generated']) && isset($_SESSION['generated_summary'])) {
    $generated_data = $_SESSION['generated_summary'];
    $message = 'Summary data generated from household records. Please review and save.';
    $messageType = 'info';
    // Clear session data after use
    unset($_SESSION['generated_summary']);
}

// Get unique barangays for dropdown
$conn = getDBConnection();
$barangay_result = $conn->query("SELECT DISTINCT barangay FROM household_profiles ORDER BY barangay");
$barangays = [];
while ($row = $barangay_result->fetch_assoc()) {
    $barangays[] = $row['barangay'];
}
$conn->close();
?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $messageType; ?>">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<div class="form-container">
    <h1>FAMILY PROFILE Survey Summary 2026</h1>
    <p style="margin-bottom: 2rem; color: #666;">Republika ng Pilipinas | Lalawigan ng Laguna | Pamahalaang Lungsod ng CABUYAO | TANGGAPANG PANLUNGSOD NG NUTRISYON</p>
    
    <form action="process_summary.php" method="POST">
        <!-- Basic Information -->
        <div class="form-section">
            <h2>Basic Information</h2>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="barangay_nutrition_scholar">BARANGAY NUTRITION SCHOLAR:</label>
                    <input type="text" id="barangay_nutrition_scholar" name="barangay_nutrition_scholar">
                </div>
                <div class="form-group">
                    <label for="barangay">BARANGAY: <span style="color: red;">*</span></label>
                    <input type="text" id="barangay" name="barangay" list="barangay-list" value="<?php echo htmlspecialchars($generated_data['barangay'] ?? ($_GET['barangay'] ?? '')); ?>" required>
                    <datalist id="barangay-list">
                        <?php foreach ($barangays as $bg): ?>
                        <option value="<?php echo htmlspecialchars($bg); ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="purok_block_street">PUROK / BLOCK / STREET:</label>
                    <input type="text" id="purok_block_street" name="purok_block_street">
                </div>
                <div class="form-group">
                    <label for="survey_period">SURVEY PERIOD:</label>
                    <input type="text" id="survey_period" name="survey_period" placeholder="e.g., January - March">
                </div>
            </div>
            <div class="form-group">
                <label for="survey_year">SURVEY YEAR: <span style="color: red;">*</span></label>
                <input type="number" id="survey_year" name="survey_year" min="2020" max="2100" value="<?php echo $generated_data['survey_year'] ?? ($_GET['year'] ?? date('Y')); ?>" required>
            </div>
        </div>

        <!-- Totals -->
        <div class="form-section">
            <h2>Totals</h2>
            <div class="form-row-3">
                <div class="form-group">
                    <label for="total_households">Total No. of Households:</label>
                    <input type="number" id="total_households" name="total_households" min="0" value="<?php echo $generated_data['total_households'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label for="total_families">Total No. of Families:</label>
                    <input type="number" id="total_families" name="total_families" min="0" value="<?php echo $generated_data['total_families'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label for="total_purok_block_street">Total No. of Purok/Block/Street:</label>
                    <input type="number" id="total_purok_block_street" name="total_purok_block_street" min="0" value="0">
                </div>
            </div>
            <div class="form-group">
                <label for="total_population">Total Population:</label>
                <input type="number" id="total_population" name="total_population" min="0" value="<?php echo $generated_data['total_population'] ?? 0; ?>">
            </div>
        </div>

        <!-- Family Size Distribution -->
        <div class="form-section">
            <h2>Family Size Distribution</h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <label>more than 10:</label>
                    <input type="number" name="family_size_more_than_10" min="0" value="<?php echo $generated_data['family_size']['more_than_10'] ?? 0; ?>">
                </div>
                <div class="summary-item">
                    <label>8-10:</label>
                    <input type="number" name="family_size_8_10" min="0" value="<?php echo $generated_data['family_size']['8_10'] ?? 0; ?>">
                </div>
                <div class="summary-item">
                    <label>6-7:</label>
                    <input type="number" name="family_size_6_7" min="0" value="<?php echo $generated_data['family_size']['6_7'] ?? 0; ?>">
                </div>
                <div class="summary-item">
                    <label>2-5:</label>
                    <input type="number" name="family_size_2_5" min="0" value="<?php echo $generated_data['family_size']['2_5'] ?? 0; ?>">
                </div>
                <div class="summary-item">
                    <label>1:</label>
                    <input type="number" name="family_size_1" min="0" value="<?php echo $generated_data['family_size']['1'] ?? 0; ?>">
                </div>
            </div>
        </div>

        <!-- Population by Age Classification -->
        <div class="form-section">
            <h2>No. of Family Members by Age Classification & Health Risk Group</h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <label>Newborn 0-28 days:</label>
                    <input type="number" name="pop_newborn" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Infants 29 days - 11 mos:</label>
                    <input type="number" name="pop_infant" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Under-five 1-4 years old:</label>
                    <input type="number" name="pop_underfive" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Children 5-9 y.o.:</label>
                    <input type="number" name="pop_children_5_9" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Adolescents 10-19 y.o.:</label>
                    <input type="number" name="pop_adolescent" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Pregnant:</label>
                    <input type="number" name="pop_pregnant" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Adolescent Pregnant:</label>
                    <input type="number" name="pop_adolescent_pregnant" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Post-Partum:</label>
                    <input type="number" name="pop_post_partum" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>15-49 y.o. (non pregnant & non-PP):</label>
                    <input type="number" name="pop_women_15_49" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Adult 20-59 y.o.:</label>
                    <input type="number" name="pop_adult_20_59" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Senior Citizens:</label>
                    <input type="number" name="pop_senior_citizen" min="0" value="0">
                </div>
                <div class="summary-item">
                    <label>Persons with Disability:</label>
                    <input type="number" name="pop_pwd" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Father Occupation Summary -->
        <div class="form-section">
            <h3>Father: Occupation</h3>
            <div class="occupation-grid">
                <div class="occupation-item">
                    <label>1. Manager:</label>
                    <input type="number" name="father_occupation_1" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>2. Professional:</label>
                    <input type="number" name="father_occupation_2" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>3. Technician & Associate Professionals:</label>
                    <input type="number" name="father_occupation_3" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>4. Clerical Support Workers:</label>
                    <input type="number" name="father_occupation_4" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>5. Service & Sales Workers:</label>
                    <input type="number" name="father_occupation_5" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>6. Skilled agricultural, forestry & fishery workers:</label>
                    <input type="number" name="father_occupation_6" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>7. Craft & related trade workers:</label>
                    <input type="number" name="father_occupation_7" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>8. Plant & machine operators & assemblers:</label>
                    <input type="number" name="father_occupation_8" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>9. Elementary occupations:</label>
                    <input type="number" name="father_occupation_9" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>10. Armed Forces Occupations:</label>
                    <input type="number" name="father_occupation_10" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>11. None:</label>
                    <input type="number" name="father_occupation_11" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Father Education Summary -->
        <div class="form-section">
            <h3>Father: Educational Attainment</h3>
            <div class="education-grid">
                <div class="education-item">
                    <label>N_None:</label>
                    <input type="number" name="father_edu_n" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>EU_Elem undergraduate:</label>
                    <input type="number" name="father_edu_eu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>EG_Elem graduate:</label>
                    <input type="number" name="father_edu_eg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>HU_High school undergraduate:</label>
                    <input type="number" name="father_edu_hu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>HG_High school graduate:</label>
                    <input type="number" name="father_edu_hg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>CU_College undergraduate:</label>
                    <input type="number" name="father_edu_cu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>CG_College graduate:</label>
                    <input type="number" name="father_edu_cg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>V_Vocational:</label>
                    <input type="number" name="father_edu_v" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>PG_Post graduate studies:</label>
                    <input type="number" name="father_edu_pg" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Mother Occupation Summary -->
        <div class="form-section">
            <h3>Mother: Occupation</h3>
            <div class="occupation-grid">
                <div class="occupation-item">
                    <label>1. Manager:</label>
                    <input type="number" name="mother_occupation_1" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>2. Professional:</label>
                    <input type="number" name="mother_occupation_2" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>3. Technician & Associate Professionals:</label>
                    <input type="number" name="mother_occupation_3" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>4. Clerical Support Workers:</label>
                    <input type="number" name="mother_occupation_4" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>5. Service & Sales Workers:</label>
                    <input type="number" name="mother_occupation_5" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>6. Skilled agricultural, forestry & fishery workers:</label>
                    <input type="number" name="mother_occupation_6" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>7. Craft & related trade workers:</label>
                    <input type="number" name="mother_occupation_7" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>8. Plant & machine operators & assemblers:</label>
                    <input type="number" name="mother_occupation_8" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>9. Elementary occupations:</label>
                    <input type="number" name="mother_occupation_9" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>10. Armed Forces Occupations:</label>
                    <input type="number" name="mother_occupation_10" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>11. None:</label>
                    <input type="number" name="mother_occupation_11" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Mother Education Summary -->
        <div class="form-section">
            <h3>Mother: Educational Attainment</h3>
            <div class="education-grid">
                <div class="education-item">
                    <label>N_None:</label>
                    <input type="number" name="mother_edu_n" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>EU_Elem undergraduate:</label>
                    <input type="number" name="mother_edu_eu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>EG_Elem graduate:</label>
                    <input type="number" name="mother_edu_eg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>HU_High school undergraduate:</label>
                    <input type="number" name="mother_edu_hu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>HG_High school graduate:</label>
                    <input type="number" name="mother_edu_hg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>CU_College undergraduate:</label>
                    <input type="number" name="mother_edu_cu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>CG_College graduate:</label>
                    <input type="number" name="mother_edu_cg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>V_Vocational:</label>
                    <input type="number" name="mother_edu_v" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>PG_Post graduate studies:</label>
                    <input type="number" name="mother_edu_pg" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Caregiver Occupation Summary -->
        <div class="form-section">
            <h3>Caregiver: Occupation</h3>
            <div class="occupation-grid">
                <div class="occupation-item">
                    <label>1. Manager:</label>
                    <input type="number" name="caregiver_occupation_1" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>2. Professional:</label>
                    <input type="number" name="caregiver_occupation_2" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>3. Technician & Associate Professionals:</label>
                    <input type="number" name="caregiver_occupation_3" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>4. Clerical Support Workers:</label>
                    <input type="number" name="caregiver_occupation_4" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>5. Service & Sales Workers:</label>
                    <input type="number" name="caregiver_occupation_5" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>6. Skilled agricultural, forestry & fishery workers:</label>
                    <input type="number" name="caregiver_occupation_6" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>7. Craft & related trade workers:</label>
                    <input type="number" name="caregiver_occupation_7" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>8. Plant & machine operators & assemblers:</label>
                    <input type="number" name="caregiver_occupation_8" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>9. Elementary occupations:</label>
                    <input type="number" name="caregiver_occupation_9" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>10. Armed Forces Occupations:</label>
                    <input type="number" name="caregiver_occupation_10" min="0" value="0">
                </div>
                <div class="occupation-item">
                    <label>11. None:</label>
                    <input type="number" name="caregiver_occupation_11" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Caregiver Education Summary -->
        <div class="form-section">
            <h3>Caregiver: Educational Attainment</h3>
            <div class="education-grid">
                <div class="education-item">
                    <label>N_None:</label>
                    <input type="number" name="caregiver_edu_n" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>EU_Elem undergraduate:</label>
                    <input type="number" name="caregiver_edu_eu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>EG_Elem graduate:</label>
                    <input type="number" name="caregiver_edu_eg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>HU_High school undergraduate:</label>
                    <input type="number" name="caregiver_edu_hu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>HG_High school graduate:</label>
                    <input type="number" name="caregiver_edu_hg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>CU_College undergraduate:</label>
                    <input type="number" name="caregiver_edu_cu" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>CG_College graduate:</label>
                    <input type="number" name="caregiver_edu_cg" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>V_Vocational:</label>
                    <input type="number" name="caregiver_edu_v" min="0" value="0">
                </div>
                <div class="education-item">
                    <label>PG_Post graduate studies:</label>
                    <input type="number" name="caregiver_edu_pg" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- Household Practices Summary -->
        <div class="form-section">
            <h2>Household Practices Summary</h2>
            <div class="form-group">
                <label for="total_family_planning">Total No. of Couple Practicing Family Planning:</label>
                <input type="number" id="total_family_planning" name="total_family_planning" min="0" value="0">
            </div>
            
            <h3>Households with:</h3>
            
            <div class="form-group">
                <label>Toilet Type:</label>
                <div class="summary-grid">
                    <div class="summary-item">
                        <label>Improved Sanitation:</label>
                        <input type="number" name="toilet_improved" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>Shared Facility:</label>
                        <input type="number" name="toilet_shared" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>Unimproved:</label>
                        <input type="number" name="toilet_unimproved" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>Open defecation:</label>
                        <input type="number" name="toilet_open_defecation" min="0" value="0">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Water Source:</label>
                <div class="summary-grid">
                    <div class="summary-item">
                        <label>Improved water source:</label>
                        <input type="number" name="water_improved" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>Unimproved water source:</label>
                        <input type="number" name="water_unimproved" min="0" value="0">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Food Production:</label>
                <div class="summary-grid">
                    <div class="summary-item">
                        <label>VG_Vegetable garden:</label>
                        <input type="number" name="food_production_vg" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>FT_Fruit:</label>
                        <input type="number" name="food_production_ft" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>PL_Poultry/livestock:</label>
                        <input type="number" name="food_production_pl" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>FP_Fishpond:</label>
                        <input type="number" name="food_production_fp" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>NA_None:</label>
                        <input type="number" name="food_production_none" min="0" value="0">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Households using:</label>
                <div class="summary-grid">
                    <div class="summary-item">
                        <label>Iodized salt:</label>
                        <input type="number" name="iodized_salt_count" min="0" value="0">
                    </div>
                    <div class="summary-item">
                        <label>Iron-Fortified Rice:</label>
                        <input type="number" name="iron_fortified_rice_count" min="0" value="0">
                    </div>
                </div>
            </div>
        </div>

        <div class="btn-group">
            <button type="button" id="generate-summary" class="btn btn-secondary">Auto-Generate from Households</button>
            <button type="submit" class="btn btn-primary">Save Survey Summary</button>
            <button type="reset" class="btn btn-secondary">Reset Form</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate summary button
    const generateBtn = document.getElementById('generate-summary');
    if (generateBtn) {
        generateBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const barangay = document.getElementById('barangay').value;
            const year = document.getElementById('survey_year').value;
            
            if (!barangay) {
                alert('Please enter a barangay first.');
                return;
            }
            
            if (confirm('This will generate summary data from all household records for ' + barangay + '. Continue?')) {
                window.location.href = 'generate_summary.php?barangay=' + 
                    encodeURIComponent(barangay) + 
                    '&year=' + encodeURIComponent(year);
            }
        });
    }
    
    <?php if ($generated_data): ?>
    // Populate form with generated data
    const data = <?php echo json_encode($generated_data); ?>;
    
    // Age groups
    if (data.age_groups) {
        if (data.age_groups.newborn) document.querySelector('[name="pop_newborn"]').value = data.age_groups.newborn;
        if (data.age_groups.infant) document.querySelector('[name="pop_infant"]').value = data.age_groups.infant;
        if (data.age_groups.underfive) document.querySelector('[name="pop_underfive"]').value = data.age_groups.underfive;
        if (data.age_groups.children_5_9) document.querySelector('[name="pop_children_5_9"]').value = data.age_groups.children_5_9;
        if (data.age_groups.adolescent) document.querySelector('[name="pop_adolescent"]').value = data.age_groups.adolescent;
        if (data.age_groups.pregnant) document.querySelector('[name="pop_pregnant"]').value = data.age_groups.pregnant;
        if (data.age_groups.adolescent_pregnant) document.querySelector('[name="pop_adolescent_pregnant"]').value = data.age_groups.adolescent_pregnant;
        if (data.age_groups.post_partum) document.querySelector('[name="pop_post_partum"]').value = data.age_groups.post_partum;
        if (data.age_groups.women_15_49) document.querySelector('[name="pop_women_15_49"]').value = data.age_groups.women_15_49;
        if (data.age_groups.adult_20_59) document.querySelector('[name="pop_adult_20_59"]').value = data.age_groups.adult_20_59;
        if (data.age_groups.senior_citizen) document.querySelector('[name="pop_senior_citizen"]').value = data.age_groups.senior_citizen;
        if (data.age_groups.pwd) document.querySelector('[name="pop_pwd"]').value = data.age_groups.pwd;
    }
    
    // Father occupation
    if (data.father_occupation) {
        for (let i = 1; i <= 11; i++) {
            const input = document.querySelector('[name="father_occupation_' + i + '"]');
            if (input && data.father_occupation[i]) input.value = data.father_occupation[i];
        }
    }
    
    // Father education
    if (data.father_education) {
        const eduMap = {N: 'n', EU: 'eu', EG: 'eg', HU: 'hu', HG: 'hg', CU: 'cu', CG: 'cg', V: 'v', PG: 'pg'};
        for (let key in eduMap) {
            const input = document.querySelector('[name="father_edu_' + eduMap[key] + '"]');
            if (input && data.father_education[key]) input.value = data.father_education[key];
        }
    }
    
    // Mother occupation
    if (data.mother_occupation) {
        for (let i = 1; i <= 11; i++) {
            const input = document.querySelector('[name="mother_occupation_' + i + '"]');
            if (input && data.mother_occupation[i]) input.value = data.mother_occupation[i];
        }
    }
    
    // Mother education
    if (data.mother_education) {
        const eduMap = {N: 'n', EU: 'eu', EG: 'eg', HU: 'hu', HG: 'hg', CU: 'cu', CG: 'cg', V: 'v', PG: 'pg'};
        for (let key in eduMap) {
            const input = document.querySelector('[name="mother_edu_' + eduMap[key] + '"]');
            if (input && data.mother_education[key]) input.value = data.mother_education[key];
        }
    }
    
    // Caregiver occupation
    if (data.caregiver_occupation) {
        for (let i = 1; i <= 11; i++) {
            const input = document.querySelector('[name="caregiver_occupation_' + i + '"]');
            if (input && data.caregiver_occupation[i]) input.value = data.caregiver_occupation[i];
        }
    }
    
    // Caregiver education
    if (data.caregiver_education) {
        const eduMap = {N: 'n', EU: 'eu', EG: 'eg', HU: 'hu', HG: 'hg', CU: 'cu', CG: 'cg', V: 'v', PG: 'pg'};
        for (let key in eduMap) {
            const input = document.querySelector('[name="caregiver_edu_' + eduMap[key] + '"]');
            if (input && data.caregiver_education[key]) input.value = data.caregiver_education[key];
        }
    }
    
    // Practices
    if (data.family_planning) document.querySelector('[name="total_family_planning"]').value = data.family_planning;
    if (data.toilet) {
        if (data.toilet[1]) document.querySelector('[name="toilet_improved"]').value = data.toilet[1];
        if (data.toilet[2]) document.querySelector('[name="toilet_shared"]').value = data.toilet[2];
        if (data.toilet[3]) document.querySelector('[name="toilet_unimproved"]').value = data.toilet[3];
        if (data.toilet[4]) document.querySelector('[name="toilet_open_defecation"]').value = data.toilet[4];
    }
    if (data.water) {
        if (data.water[1]) document.querySelector('[name="water_improved"]').value = data.water[1];
        if (data.water[2]) document.querySelector('[name="water_unimproved"]').value = data.water[2];
    }
    if (data.food_production) {
        if (data.food_production.VG) document.querySelector('[name="food_production_vg"]').value = data.food_production.VG;
        if (data.food_production.FT) document.querySelector('[name="food_production_ft"]').value = data.food_production.FT;
        if (data.food_production.PL) document.querySelector('[name="food_production_pl"]').value = data.food_production.PL;
        if (data.food_production.FP) document.querySelector('[name="food_production_fp"]').value = data.food_production.FP;
        if (data.food_production.NA) document.querySelector('[name="food_production_none"]').value = data.food_production.NA;
    }
    if (data.iodized_salt) document.querySelector('[name="iodized_salt_count"]').value = data.iodized_salt;
    if (data.iron_fortified_rice) document.querySelector('[name="iron_fortified_rice_count"]').value = data.iron_fortified_rice;
    <?php endif; ?>
});
</script>

<?php include 'includes/footer.php'; ?>
