-- Nutrition Office Database Schema
-- For Cabuyao City Nutrition Office

CREATE DATABASE IF NOT EXISTS nutrition_office CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nutrition_office;

-- Table for Household Profile (BNS Form 1A)
CREATE TABLE IF NOT EXISTS household_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    household_number VARCHAR(50) NOT NULL,
    purok_sito VARCHAR(100),
    barangay VARCHAR(100) NOT NULL,
    municipality_city VARCHAR(100) DEFAULT 'CABUYAO',
    province VARCHAR(100) DEFAULT 'Laguna',
    
    -- Household Identification
    number_of_families INT DEFAULT 1,
    number_of_members INT NOT NULL,
    nhts_household ENUM('1-NHTS 4Ps', '2-NHTS Non-4Ps', '3-Non-NHTS') DEFAULT '3-Non-NHTS',
    indigenous_group ENUM('1-IP', '2-Non-IP') DEFAULT '2-Non-IP',
    
    -- Family Members by Age Classification (Male/Female)
    newborn_male INT DEFAULT 0,
    newborn_female INT DEFAULT 0,
    infant_male INT DEFAULT 0,
    infant_female INT DEFAULT 0,
    underfive_male INT DEFAULT 0,
    underfive_female INT DEFAULT 0,
    children_5_9_male INT DEFAULT 0,
    children_5_9_female INT DEFAULT 0,
    adolescent_male INT DEFAULT 0,
    adolescent_female INT DEFAULT 0,
    pregnant INT DEFAULT 0,
    adolescent_pregnant INT DEFAULT 0,
    post_partum INT DEFAULT 0,
    women_15_49_nonpregnant INT DEFAULT 0,
    adult_20_59_male INT DEFAULT 0,
    adult_20_59_female INT DEFAULT 0,
    senior_citizen_male INT DEFAULT 0,
    senior_citizen_female INT DEFAULT 0,
    pwd_male INT DEFAULT 0,
    pwd_female INT DEFAULT 0,
    
    -- Father Information
    father_name VARCHAR(255),
    father_occupation INT,
    father_education VARCHAR(10),
    
    -- Mother Information
    mother_name VARCHAR(255),
    mother_occupation INT,
    mother_education VARCHAR(10),
    
    -- Caregiver Information
    caregiver_name VARCHAR(255),
    caregiver_occupation INT,
    caregiver_education VARCHAR(10),
    
    -- Household Practices
    family_planning ENUM('Yes', 'No') DEFAULT 'No',
    toilet_type INT DEFAULT 1,
    water_source INT DEFAULT 1,
    food_production VARCHAR(50),
    iodized_salt ENUM('Yes', 'No') DEFAULT 'No',
    iron_fortified_rice ENUM('Yes', 'No') DEFAULT 'No',
    
    -- Metadata
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_barangay (barangay),
    INDEX idx_purok (purok_sito),
    INDEX idx_household_number (household_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table for Family Profile Survey Summary
CREATE TABLE IF NOT EXISTS survey_summaries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barangay_nutrition_scholar VARCHAR(255),
    barangay VARCHAR(100) NOT NULL,
    purok_block_street VARCHAR(100),
    survey_period VARCHAR(50),
    survey_year YEAR NOT NULL,
    
    -- Totals
    total_households INT DEFAULT 0,
    total_families INT DEFAULT 0,
    total_purok_block_street INT DEFAULT 0,
    total_population INT DEFAULT 0,
    
    -- Family Size Distribution
    family_size_more_than_10 INT DEFAULT 0,
    family_size_8_10 INT DEFAULT 0,
    family_size_6_7 INT DEFAULT 0,
    family_size_2_5 INT DEFAULT 0,
    family_size_1 INT DEFAULT 0,
    
    -- Population by Age Classification
    pop_newborn INT DEFAULT 0,
    pop_infant INT DEFAULT 0,
    pop_underfive INT DEFAULT 0,
    pop_children_5_9 INT DEFAULT 0,
    pop_adolescent INT DEFAULT 0,
    pop_pregnant INT DEFAULT 0,
    pop_adolescent_pregnant INT DEFAULT 0,
    pop_post_partum INT DEFAULT 0,
    pop_women_15_49 INT DEFAULT 0,
    pop_adult_20_59 INT DEFAULT 0,
    pop_senior_citizen INT DEFAULT 0,
    pop_pwd INT DEFAULT 0,
    
    -- Father Occupation Summary (1-11)
    father_occupation_1 INT DEFAULT 0,
    father_occupation_2 INT DEFAULT 0,
    father_occupation_3 INT DEFAULT 0,
    father_occupation_4 INT DEFAULT 0,
    father_occupation_5 INT DEFAULT 0,
    father_occupation_6 INT DEFAULT 0,
    father_occupation_7 INT DEFAULT 0,
    father_occupation_8 INT DEFAULT 0,
    father_occupation_9 INT DEFAULT 0,
    father_occupation_10 INT DEFAULT 0,
    father_occupation_11 INT DEFAULT 0,
    
    -- Father Education Summary
    father_edu_n INT DEFAULT 0,
    father_edu_eu INT DEFAULT 0,
    father_edu_eg INT DEFAULT 0,
    father_edu_hu INT DEFAULT 0,
    father_edu_hg INT DEFAULT 0,
    father_edu_cu INT DEFAULT 0,
    father_edu_cg INT DEFAULT 0,
    father_edu_v INT DEFAULT 0,
    father_edu_pg INT DEFAULT 0,
    
    -- Mother Occupation Summary (1-11)
    mother_occupation_1 INT DEFAULT 0,
    mother_occupation_2 INT DEFAULT 0,
    mother_occupation_3 INT DEFAULT 0,
    mother_occupation_4 INT DEFAULT 0,
    mother_occupation_5 INT DEFAULT 0,
    mother_occupation_6 INT DEFAULT 0,
    mother_occupation_7 INT DEFAULT 0,
    mother_occupation_8 INT DEFAULT 0,
    mother_occupation_9 INT DEFAULT 0,
    mother_occupation_10 INT DEFAULT 0,
    mother_occupation_11 INT DEFAULT 0,
    
    -- Mother Education Summary
    mother_edu_n INT DEFAULT 0,
    mother_edu_eu INT DEFAULT 0,
    mother_edu_eg INT DEFAULT 0,
    mother_edu_hu INT DEFAULT 0,
    mother_edu_hg INT DEFAULT 0,
    mother_edu_cu INT DEFAULT 0,
    mother_edu_cg INT DEFAULT 0,
    mother_edu_v INT DEFAULT 0,
    mother_edu_pg INT DEFAULT 0,
    
    -- Caregiver Occupation Summary (1-11)
    caregiver_occupation_1 INT DEFAULT 0,
    caregiver_occupation_2 INT DEFAULT 0,
    caregiver_occupation_3 INT DEFAULT 0,
    caregiver_occupation_4 INT DEFAULT 0,
    caregiver_occupation_5 INT DEFAULT 0,
    caregiver_occupation_6 INT DEFAULT 0,
    caregiver_occupation_7 INT DEFAULT 0,
    caregiver_occupation_8 INT DEFAULT 0,
    caregiver_occupation_9 INT DEFAULT 0,
    caregiver_occupation_10 INT DEFAULT 0,
    caregiver_occupation_11 INT DEFAULT 0,
    
    -- Caregiver Education Summary
    caregiver_edu_n INT DEFAULT 0,
    caregiver_edu_eu INT DEFAULT 0,
    caregiver_edu_eg INT DEFAULT 0,
    caregiver_edu_hu INT DEFAULT 0,
    caregiver_edu_hg INT DEFAULT 0,
    caregiver_edu_cu INT DEFAULT 0,
    caregiver_edu_cg INT DEFAULT 0,
    caregiver_edu_v INT DEFAULT 0,
    caregiver_edu_pg INT DEFAULT 0,
    
    -- Household Practices Summary
    total_family_planning INT DEFAULT 0,
    toilet_improved INT DEFAULT 0,
    toilet_shared INT DEFAULT 0,
    toilet_unimproved INT DEFAULT 0,
    toilet_open_defecation INT DEFAULT 0,
    water_improved INT DEFAULT 0,
    water_unimproved INT DEFAULT 0,
    food_production_vg INT DEFAULT 0,
    food_production_ft INT DEFAULT 0,
    food_production_pl INT DEFAULT 0,
    food_production_fp INT DEFAULT 0,
    food_production_none INT DEFAULT 0,
    iodized_salt_count INT DEFAULT 0,
    iron_fortified_rice_count INT DEFAULT 0,
    
    -- Metadata
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_barangay (barangay),
    INDEX idx_year (survey_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
