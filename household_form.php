<?php
$pageTitle = 'Household Profile (BNS Form 1A)';
include 'includes/header.php';

$message = '';
$messageType = '';

if (isset($_GET['success'])) {
    $message = 'Household profile saved successfully!';
    $messageType = 'success';
}
?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $messageType; ?>">
    <?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>

<div class="form-container">
    <h1>BNS Form No. 1A - HOUSEHOLD PROFILE</h1>
    <p style="margin-bottom: 2rem; color: #666;">Philippine Plan of Action for Nutrition | Edited 18 March 2024</p>
    
    <form action="process_household.php" method="POST">
        <!-- Location Information -->
        <div class="form-section">
            <h2>Location Information</h2>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="purok_sito">Purok/Sito:</label>
                    <input type="text" id="purok_sito" name="purok_sito">
                </div>
                <div class="form-group">
                    <label for="barangay">Barangay: <span style="color: red;">*</span></label>
                    <input type="text" id="barangay" name="barangay" required>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="municipality_city">Municipality/City:</label>
                    <input type="text" id="municipality_city" name="municipality_city" value="CABUYAO">
                </div>
                <div class="form-group">
                    <label for="province">Province:</label>
                    <input type="text" id="province" name="province" value="Laguna">
                </div>
            </div>
        </div>

        <!-- Household Identification -->
        <div class="form-section">
            <h2>Household Identification</h2>
            <div class="form-row-3">
                <div class="form-group">
                    <label for="household_number">No. of HH No. <span style="color: red;">*</span></label>
                    <input type="text" id="household_number" name="household_number" required>
                </div>
                <div class="form-group">
                    <label for="number_of_families">Number of family living in the house:</label>
                    <input type="number" id="number_of_families" name="number_of_families" min="1" value="1">
                </div>
                <div class="form-group">
                    <label for="number_of_members">Number of HH members <span style="color: red;">*</span></label>
                    <input type="number" id="number_of_members" name="number_of_members" min="1" required readonly>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label>NHTS Household:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="nhts_household" value="1-NHTS 4Ps"> 1-NHTS 4Ps</label>
                        <label><input type="radio" name="nhts_household" value="2-NHTS Non-4Ps"> 2-NHTS Non-4Ps</label>
                        <label><input type="radio" name="nhts_household" value="3-Non-NHTS" checked> 3-Non-NHTS</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Indigenous Group:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="indigenous_group" value="1-IP"> 1-IP</label>
                        <label><input type="radio" name="indigenous_group" value="2-Non-IP" checked> 2-Non-IP</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Number of Family Members by Age Classification / Health Risk Group -->
        <div class="form-section">
            <h2>Number of Family Members by Age Classification / Health Risk Group</h2>
            
            <div class="age-group-grid">
                <div class="age-group-item">
                    <label>Newborn (0-28 days) - Male:</label>
                    <input type="number" name="newborn_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Newborn (0-28 days) - Female:</label>
                    <input type="number" name="newborn_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Infant (29 days-11 months) - Male:</label>
                    <input type="number" name="infant_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Infant (29 days-11 months) - Female:</label>
                    <input type="number" name="infant_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Under-five (1-4 years old) - Male:</label>
                    <input type="number" name="underfive_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Under-five (1-4 years old) - Female:</label>
                    <input type="number" name="underfive_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Children 5-9 y.o. - Male:</label>
                    <input type="number" name="children_5_9_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Children 5-9 y.o. - Female:</label>
                    <input type="number" name="children_5_9_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Adolescence (10-19 y.o.) - Male:</label>
                    <input type="number" name="adolescent_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Adolescence (10-19 y.o.) - Female:</label>
                    <input type="number" name="adolescent_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Pregnant:</label>
                    <input type="number" name="pregnant" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Adolescent Pregnant:</label>
                    <input type="number" name="adolescent_pregnant" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Post-Partum (PP):</label>
                    <input type="number" name="post_partum" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>15-49 y.o. not pregnant & non PP (F):</label>
                    <input type="number" name="women_15_49_nonpregnant" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Adult 20-59 y.o. - Male:</label>
                    <input type="number" name="adult_20_59_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Adult 20-59 y.o. - Female:</label>
                    <input type="number" name="adult_20_59_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Senior Citizens - Male:</label>
                    <input type="number" name="senior_citizen_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Senior Citizens - Female:</label>
                    <input type="number" name="senior_citizen_female" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Person With Disability - Male:</label>
                    <input type="number" name="pwd_male" min="0" value="0" class="age-input">
                </div>
                <div class="age-group-item">
                    <label>Person With Disability - Female:</label>
                    <input type="number" name="pwd_female" min="0" value="0" class="age-input">
                </div>
            </div>
        </div>

        <!-- Father Information -->
        <div class="form-section">
            <h2>Father Information</h2>
            <div class="form-group">
                <label for="father_name">Name of Father:</label>
                <input type="text" id="father_name" name="father_name">
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="father_occupation">Occupation:</label>
                    <select id="father_occupation" name="father_occupation">
                        <option value="">Select...</option>
                        <option value="1">1 - Manager</option>
                        <option value="2">2 - Professional</option>
                        <option value="3">3 - Technician & Associate Professionals</option>
                        <option value="4">4 - Clerical Support Workers</option>
                        <option value="5">5 - Service & Sales Workers</option>
                        <option value="6">6 - Skilled agricultural, forestry & fishery workers</option>
                        <option value="7">7 - Craft & related trade workers</option>
                        <option value="8">8 - Plant & machine operators & assemblers</option>
                        <option value="9">9 - Elementary occupations</option>
                        <option value="10">10 - Armed Forces Occupations</option>
                        <option value="11">11 - None</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="father_education">Educational Attainment:</label>
                    <select id="father_education" name="father_education">
                        <option value="">Select...</option>
                        <option value="N">N - None</option>
                        <option value="EU">EU - Elementary undergraduate</option>
                        <option value="EG">EG - Elementary graduate</option>
                        <option value="HU">HU - High school undergraduate</option>
                        <option value="HG">HG - High school graduate</option>
                        <option value="CU">CU - College undergraduate</option>
                        <option value="CG">CG - College graduate</option>
                        <option value="V">V - Vocational</option>
                        <option value="PG">PG - Post graduate studies</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Mother Information -->
        <div class="form-section">
            <h2>Mother Information</h2>
            <div class="form-group">
                <label for="mother_name">Name of Mother:</label>
                <input type="text" id="mother_name" name="mother_name">
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="mother_occupation">Occupation:</label>
                    <select id="mother_occupation" name="mother_occupation">
                        <option value="">Select...</option>
                        <option value="1">1 - Manager</option>
                        <option value="2">2 - Professional</option>
                        <option value="3">3 - Technician & Associate Professionals</option>
                        <option value="4">4 - Clerical Support Workers</option>
                        <option value="5">5 - Service & Sales Workers</option>
                        <option value="6">6 - Skilled agricultural, forestry & fishery workers</option>
                        <option value="7">7 - Craft & related trade workers</option>
                        <option value="8">8 - Plant & machine operators & assemblers</option>
                        <option value="9">9 - Elementary occupations</option>
                        <option value="10">10 - Armed Forces Occupations</option>
                        <option value="11">11 - None</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="mother_education">Educational Attainment:</label>
                    <select id="mother_education" name="mother_education">
                        <option value="">Select...</option>
                        <option value="N">N - None</option>
                        <option value="EU">EU - Elementary undergraduate</option>
                        <option value="EG">EG - Elementary graduate</option>
                        <option value="HU">HU - High school undergraduate</option>
                        <option value="HG">HG - High school graduate</option>
                        <option value="CU">CU - College undergraduate</option>
                        <option value="CG">CG - College graduate</option>
                        <option value="V">V - Vocational</option>
                        <option value="PG">PG - Post graduate studies</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Caregiver Information -->
        <div class="form-section">
            <h2>Caregiver Information</h2>
            <div class="form-group">
                <label for="caregiver_name">Name of Caregiver:</label>
                <input type="text" id="caregiver_name" name="caregiver_name">
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="caregiver_occupation">Occupation:</label>
                    <select id="caregiver_occupation" name="caregiver_occupation">
                        <option value="">Select...</option>
                        <option value="1">1 - Manager</option>
                        <option value="2">2 - Professional</option>
                        <option value="3">3 - Technician & Associate Professionals</option>
                        <option value="4">4 - Clerical Support Workers</option>
                        <option value="5">5 - Service & Sales Workers</option>
                        <option value="6">6 - Skilled agricultural, forestry & fishery workers</option>
                        <option value="7">7 - Craft & related trade workers</option>
                        <option value="8">8 - Plant & machine operators & assemblers</option>
                        <option value="9">9 - Elementary occupations</option>
                        <option value="10">10 - Armed Forces Occupations</option>
                        <option value="11">11 - None</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="caregiver_education">Educational Attainment:</label>
                    <select id="caregiver_education" name="caregiver_education">
                        <option value="">Select...</option>
                        <option value="N">N - None</option>
                        <option value="EU">EU - Elementary undergraduate</option>
                        <option value="EG">EG - Elementary graduate</option>
                        <option value="HU">HU - High school undergraduate</option>
                        <option value="HG">HG - High school graduate</option>
                        <option value="CU">CU - College undergraduate</option>
                        <option value="CG">CG - College graduate</option>
                        <option value="V">V - Vocational</option>
                        <option value="PG">PG - Post graduate studies</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Household Practices -->
        <div class="form-section">
            <h2>Household Practices</h2>
            <div class="form-group">
                <label>Couple Practicing Family Planning:</label>
                <div class="radio-group">
                    <label><input type="radio" name="family_planning" value="Yes"> Yes</label>
                    <label><input type="radio" name="family_planning" value="No" checked> No</label>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="toilet_type">Toilet Type:</label>
                    <select id="toilet_type" name="toilet_type">
                        <option value="1">1 - Improved sanitation</option>
                        <option value="2">2 - Shared facility</option>
                        <option value="3">3 - Unimproved</option>
                        <option value="4">4 - Open defecation</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="water_source">Water Source:</label>
                    <select id="water_source" name="water_source">
                        <option value="1">1 - Improved source</option>
                        <option value="2">2 - Unimproved source</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="food_production">Food Production Activity:</label>
                <select id="food_production" name="food_production">
                    <option value="NA">NA - None</option>
                    <option value="VG">VG - Vegetable Garden</option>
                    <option value="FT">FT - Fruit</option>
                    <option value="PL">PL - Poultry/Livestock</option>
                    <option value="FP">FP - Fish pond</option>
                </select>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label>HH using Iodized Salt:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="iodized_salt" value="Yes"> Yes</label>
                        <label><input type="radio" name="iodized_salt" value="No" checked> No</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>HH using Iron-Fortified Rice:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="iron_fortified_rice" value="Yes"> Yes</label>
                        <label><input type="radio" name="iron_fortified_rice" value="No" checked> No</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Save Household Profile</button>
            <button type="reset" class="btn btn-secondary">Reset Form</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
// Auto-calculate total members
document.addEventListener('DOMContentLoaded', function() {
    const ageInputs = document.querySelectorAll('.age-input');
    const totalMembersInput = document.getElementById('number_of_members');
    
    function calculateTotal() {
        let total = 0;
        ageInputs.forEach(input => {
            total += parseInt(input.value) || 0;
        });
        totalMembersInput.value = total;
    }
    
    ageInputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
    
    // Initial calculation
    calculateTotal();
});
</script>

<?php include 'includes/footer.php'; ?>
