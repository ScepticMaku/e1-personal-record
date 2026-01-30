<?php

session_start();

$uploadDir = "img/";
$maxFileSize = 5 * 1024 * 1024;
$allowedTypes = array('jpg', 'jpeg', 'png');

$host = "localhost";
$username = "root";
$password = "";
$database = "ss_form";

$sql = "INSERT INTO personal_infos (
      ss_number, last_name, first_name, middle_name, suffix, date_of_birth, sex, civil_status, tax_id_number, nationality, religion, phone_number, email_address, telephone_number
    ) VALUES (
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $pobQuery = "INSERT INTO place_of_births (
      personal_info_id, city, province, country
    ) VALUES (
      ?, ?, ?, ?
    )";

    $homeAddrQuery = "INSERT INTO home_addresses (
      personal_info_id, unitno_and_bldgname, houselot_and_blkno, street_name, subdivision, barangay, city, province, country
    ) VALUES (
      ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $fatherNameQuery = "INSERT INTO father_names (
      personal_info_id, last_name, first_name, middle_name, suffix
    ) VALUES (
      ?, ?, ? ,?, ?
    )";

    $maidenNameQuery = "INSERT INTO maiden_names (
      personal_info_id, last_name, first_name, middle_name, suffix
    ) VALUES (
      ?, ?, ? ,?, ?
    )";

    $spouseNamesQuery = "INSERT INTO spouse_names (
      personal_info_id, last_name, first_name, middle_name, suffix, date_of_birth
    ) VALUES (
      ?, ?, ? ,?, ?, ?
    )";

    $childrenNamesQuery = "INSERT INTO children_names (
      personal_info_id, last_name, first_name, middle_name, suffix, date_of_birth
    ) VALUES (
      ?, ?, ? ,?, ?, ?
    )";

    $otherBenNamesQuery = "INSERT INTO other_beneficiary_names (
      personal_info_id, last_name, first_name, middle_name, suffix, relationship, date_of_birth
    ) VALUES (
      ?, ?, ? ,?, ?, ?, ?
    )";

    $selfEmployedsQuery = "INSERT INTO self_employeds (
      personal_info_id, profession, year_started, monthly_earnings
    ) VALUES (
      ?, ?, ?, ?
    )";

    $ofwQuery = "INSERT INTO overseas_filipino_workers (
      personal_info_id, foreign_address, monthly_earnings, flexi_fund
    ) VALUES (
      ?, ?, ?, ?
    )";

    $nwsQuery = "INSERT INTO non_working_spouse (
      personal_info_id, ss_ref_no, monthly_income, signature_path
    ) VALUES (
      ?, ?, ? ,?
    )";

    $certificationQuery = "INSERT INTO certification (
      personal_info_id, certification_signature_path, certification_date, right_thumb_path, right_index_path
    ) VALUES (
      ?, ? ,?, ?, ?
    )";

    $ssInfoQuery = "INSERT INTO ss_info (
      personal_info_id, business_code, ss_contribution, start_of_payment, working_spouse_msc, approved_msc, flexi_fund_app, receivedby_signature_path, receivedby_datetime, receivedprocessedby_signature_path, receivedprocessedby_datetime, reviewedby_signature_path, reviewedby_datetime
    ) VALUES (
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";


$uploadedFiles = array();

$ss_number = isset($_POST['ss-number']) ? htmlspecialchars(trim($_POST['ss-number'])) : '';
$last_name = isset($_POST['last-name']) ? htmlspecialchars(trim($_POST['last-name'])) : '';
$first_name = isset($_POST['first-name']) ? htmlspecialchars(trim($_POST['first-name'])) : '';
$middle_name = isset($_POST['middle-name']) ? htmlspecialchars(trim($_POST['middle-name'])) : '';
$suffix = isset($_POST['suffix']) ? htmlspecialchars(trim($_POST['suffix'])) : '';
$date_of_birth = isset($_POST['date-of-birth']) ? $_POST['date-of-birth'] : '';
$sex = isset($_POST['sex']) ? $_POST['sex'] : '';
$civil_status_radio = isset($_POST['civil-status-radio']) ? $_POST['civil-status-radio'] : '';
$civil_status_field = isset($_POST['civil-status-field']) ? htmlspecialchars(trim($_POST['civil-status-field'])) : '';
$civil_status = ($civil_status_radio == "Others") ? $civil_status_field : $civil_status = $civil_status_radio;
$tax_id_number = isset($_POST['tax-id-number']) ? htmlspecialchars(trim($_POST['tax-id-number'])) : '';
$nationality = isset($_POST['nationality']) ? htmlspecialchars(trim($_POST['nationality'])) : '';
$religion = isset($_POST['religion']) ? htmlspecialchars(trim($_POST['religion'])) : '';

// Place of Birth
$same_with_home = isset($_POST['same-with-home']) ? 1 : 0; // checkbox returns 1 if checked
$pob_city = isset($_POST['pob-city']) ? htmlspecialchars(trim($_POST['pob-city'])) : '';
$pob_province = isset($_POST['pob-province']) ? htmlspecialchars(trim($_POST['pob-province'])) : '';
$pob_country = isset($_POST['pob-country']) ? htmlspecialchars(trim($_POST['pob-country'])) : '';

// Home Address
$ha_unitno_and_bldg_name = isset($_POST['ha-unitno-and-bldg-name']) ? htmlspecialchars(trim($_POST['ha-unitno-and-bldg-name'])) : '';
$ha_houselot_and_blkno = isset($_POST['ha-houselot-and-blkno']) ? htmlspecialchars(trim($_POST['ha-houselot-and-blkno'])) : '';
$ha_street_name = isset($_POST['ha-street-name']) ? htmlspecialchars(trim($_POST['ha-street-name'])) : '';
$ha_subdivision = isset($_POST['ha-subdivision']) ? htmlspecialchars(trim($_POST['ha-subdivision'])) : '';
$ha_barangay = isset($_POST['ha-barangay']) ? htmlspecialchars(trim($_POST['ha-barangay'])) : '';
$ha_city = ($same_with_home == 0) ? (isset($_POST['ha-city']) ? htmlspecialchars(trim($_POST['ha-city'])) : '') : $pob_city;
$ha_province = ($same_with_home == 0) ? (isset($_POST['ha-province']) ? htmlspecialchars(trim($_POST['ha-province'])) : '') : $pob_province;
$ha_country = ($same_with_home == 0) ? (isset($_POST['ha-country']) ? htmlspecialchars(trim($_POST['ha-country'])) : '') : $pob_country;

// Contact Information
$phone_number = isset($_POST['phone-number']) ? htmlspecialchars(trim($_POST['phone-number'])) : '';
$email_address = isset($_POST['email-address']) ? htmlspecialchars(trim($_POST['email-address'])) : '';
$telephone_number = isset($_POST['telephone-number']) ? htmlspecialchars(trim($_POST['telephone-number'])) : '';

// Father's Information
$father_last_name = isset($_POST['father-last-name']) ? htmlspecialchars(trim($_POST['father-last-name'])) : '';
$father_first_name = isset($_POST['father-first-name']) ? htmlspecialchars(trim($_POST['father-first-name'])) : '';
$father_middle_name = isset($_POST['father-middle-name']) ? htmlspecialchars(trim($_POST['father-middle-name'])) : '';
$father_suffix = isset($_POST['father-suffix']) ? htmlspecialchars(trim($_POST['father-suffix'])) : '';

// Mother's Maiden Name
$maiden_last_name = isset($_POST['maiden-last-name']) ? htmlspecialchars(trim($_POST['maiden-last-name'])) : '';
$maiden_first_name = isset($_POST['maiden-first-name']) ? htmlspecialchars(trim($_POST['maiden-first-name'])) : '';
$maiden_middle_name = isset($_POST['maiden-middle-name']) ? htmlspecialchars(trim($_POST['maiden-middle-name'])) : '';
$maiden_suffix = isset($_POST['maiden-suffix']) ? htmlspecialchars(trim($_POST['maiden-suffix'])) : '';

// ==================== BENEFICIARIES ====================
// Spouse
$spouse_last_name = isset($_POST['spouse-last-name']) ? htmlspecialchars(trim($_POST['spouse-last-name'])) : '';
$spouse_first_name = isset($_POST['spouse-first-name']) ? htmlspecialchars(trim($_POST['spouse-first-name'])) : '';
$spouse_middle_name = isset($_POST['spouse-middle-name']) ? htmlspecialchars(trim($_POST['spouse-middle-name'])) : '';
$spouse_suffix = isset($_POST['spouse-suffix']) ? htmlspecialchars(trim($_POST['spouse-suffix'])) : '';
$spouse_date_of_birth = isset($_POST['spouse-date-of-birth']) ? $_POST['spouse-date-of-birth'] : '';

// Children
$child1_last_name = isset($_POST['child1-last-name']) ? htmlspecialchars(trim($_POST['child1-last-name'])) : '';
$child1_first_name = isset($_POST['child1-first-name']) ? htmlspecialchars(trim($_POST['child1-first-name'])) : '';
$child1_middle_name = isset($_POST['child1-middle-name']) ? htmlspecialchars(trim($_POST['child1-middle-name'])) : '';
$child1_suffix = isset($_POST['child1-suffix']) ? htmlspecialchars(trim($_POST['child1-suffix'])) : '';
$child1_date_of_birth = isset($_POST['child1-date-of-birth']) ? $_POST['child1-date-of-birth'] : '';

$child2_last_name = isset($_POST['child2-last-name']) ? htmlspecialchars(trim($_POST['child2-last-name'])) : '';
$child2_first_name = isset($_POST['child2-first-name']) ? htmlspecialchars(trim($_POST['child2-first-name'])) : '';
$child2_middle_name = isset($_POST['child2-middle-name']) ? htmlspecialchars(trim($_POST['child2-middle-name'])) : '';
$child2_suffix = isset($_POST['child2-suffix']) ? htmlspecialchars(trim($_POST['child2-suffix'])) : '';
$child2_date_of_birth = isset($_POST['child2-date-of-birth']) ? $_POST['child2-date-of-birth'] : '';

$child3_last_name = isset($_POST['child3-last-name']) ? htmlspecialchars(trim($_POST['child3-last-name'])) : '';
$child3_first_name = isset($_POST['child3-first-name']) ? htmlspecialchars(trim($_POST['child3-first-name'])) : '';
$child3_middle_name = isset($_POST['child3-middle-name']) ? htmlspecialchars(trim($_POST['child3-middle-name'])) : '';
$child3_suffix = isset($_POST['child3-suffix']) ? htmlspecialchars(trim($_POST['child3-suffix'])) : '';
$child3_date_of_birth = isset($_POST['child3-date-of-birth']) ? $_POST['child3-date-of-birth'] : '';

$child4_last_name = isset($_POST['child4-last-name']) ? htmlspecialchars(trim($_POST['child4-last-name'])) : '';
$child4_first_name = isset($_POST['child4-first-name']) ? htmlspecialchars(trim($_POST['child4-first-name'])) : '';
$child4_middle_name = isset($_POST['child4-middle-name']) ? htmlspecialchars(trim($_POST['child4-middle-name'])) : '';
$child4_suffix = isset($_POST['child4-suffix']) ? htmlspecialchars(trim($_POST['child4-suffix'])) : '';
$child4_date_of_birth = isset($_POST['child4-date-of-birth']) ? $_POST['child4-date-of-birth'] : '';

$child5_last_name = isset($_POST['child5-last-name']) ? htmlspecialchars(trim($_POST['child5-last-name'])) : '';
$child5_first_name = isset($_POST['child5-first-name']) ? htmlspecialchars(trim($_POST['child5-first-name'])) : '';
$child5_middle_name = isset($_POST['child5-middle-name']) ? htmlspecialchars(trim($_POST['child5-middle-name'])) : '';
$child5_suffix = isset($_POST['child5-suffix']) ? htmlspecialchars(trim($_POST['child5-suffix'])) : '';
$child5_date_of_birth = isset($_POST['child5-date-of-birth']) ? $_POST['child5-date-of-birth'] : '';

// Other Beneficiaries
$other_beneficiary1_last_name = isset($_POST['other-beneficiary1-last-name']) ? htmlspecialchars(trim($_POST['other-beneficiary1-last-name'])) : '';
$other_beneficiary1_first_name = isset($_POST['other-beneficiary1-first-name']) ? htmlspecialchars(trim($_POST['other-beneficiary1-first-name'])) : '';
$other_beneficiary1_middle_name = isset($_POST['other-beneficiary1-middle-name']) ? htmlspecialchars(trim($_POST['other-beneficiary1-middle-name'])) : '';
$other_beneficiary1_suffix = isset($_POST['other-beneficiary1-suffix']) ? htmlspecialchars(trim($_POST['other-beneficiary1-suffix'])) : '';
$other_beneficiary1_relationship = isset($_POST['other-beneficiary1-relationship']) ? htmlspecialchars(trim($_POST['other-beneficiary1-relationship'])) : '';
$other_beneficiary1_date_of_birth = isset($_POST['other-beneficiary1-date-of-birth']) ? $_POST['other-beneficiary1-date-of-birth'] : '';

$other_beneficiary2_last_name = isset($_POST['other-beneficiary2-last-name']) ? htmlspecialchars(trim($_POST['other-beneficiary2-last-name'])) : '';
$other_beneficiary2_first_name = isset($_POST['other-beneficiary2-first-name']) ? htmlspecialchars(trim($_POST['other-beneficiary2-first-name'])) : '';
$other_beneficiary2_middle_name = isset($_POST['other-beneficiary2-middle-name']) ? htmlspecialchars(trim($_POST['other-beneficiary2-middle-name'])) : '';
$other_beneficiary2_suffix = isset($_POST['other-beneficiary2-suffix']) ? htmlspecialchars(trim($_POST['other-beneficiary2-suffix'])) : '';
$other_beneficiary2_relationship = isset($_POST['other-beneficiary2-relationship']) ? htmlspecialchars(trim($_POST['other-beneficiary2-relationship'])) : '';
$other_beneficiary2_date_of_birth = isset($_POST['other-beneficiary2-date-of-birth']) ? $_POST['other-beneficiary2-date-of-birth'] : '';


// ==================== FOR SELF-EMPLOYED/OFW/NWS ====================
// Self-Employed
$profession = isset($_POST['profession']) ? htmlspecialchars(trim($_POST['profession'])) : '';
$year_started = isset($_POST['year-started']) ? htmlspecialchars(trim($_POST['year-started'])) : '';
$monthly_earnings = isset($_POST['monthly-earnings']) ? htmlspecialchars(trim($_POST['monthly-earnings'])) : '';

// Overseas Filipino Worker
$foreign_address = isset($_POST['foreign-address']) ? htmlspecialchars(trim($_POST['foreign-address'])) : '';
$ofw_monthly_earnings = isset($_POST['ofw-monthly-earnings']) ? htmlspecialchars(trim($_POST['ofw-monthly-earnings'])) : '';
$flexi_fund = isset($_POST['flexi-fund']) ? $_POST['flexi-fund'] : '';

// Non-Working Spouse
$ss_ref_no = isset($_POST['ss-ref-no']) ? htmlspecialchars(trim($_POST['ss-ref-no'])) : '';
$monthly_income = isset($_POST['monthly-income']) ? htmlspecialchars(trim($_POST['monthly-income'])) : '';

// ==================== CERTIFICATION ====================
$certification_date = isset($_POST['certification-date']) ? $_POST['certification-date'] : '';

// ==================== PART II: SSS FIELDS ====================
$business_code = isset($_POST['business-code']) ? htmlspecialchars(trim($_POST['business-code'])) : '';
$ss_contribution = isset($_POST['ss-contribution']) ? htmlspecialchars(trim($_POST['ss-contribution'])) : '';
$start_of_payment = isset($_POST['start-of-payment']) ? htmlspecialchars(trim($_POST['start-of-payment'])) : '';
$working_spouse_msc = isset($_POST['working-spouse-msc']) ? htmlspecialchars(trim($_POST['working-spouse-msc'])) : '';
$approved_msc = isset($_POST['approved-msc']) ? htmlspecialchars(trim($_POST['approved-msc'])) : '';
$flexi_fund_application = isset($_POST['flexi-fund-application']) ? $_POST['flexi-fund-application'] : '';
$receive_datetime = isset($_POST['receive-datetime']) ? $_POST['receive-datetime'] : '';
$process_datetime = isset($_POST['process-datetime']) ? $_POST['process-datetime'] : '';
$review_datetime = isset($_POST['review-datetime']) ? $_POST['review-datetime'] : '';


$fileInputs = array(
    'working-spouse-signature',
    'certification-signature', 
    'right-thumb',
    'right-index',
    'received-by',
    'received-processed-by',
    'reviewed-by'
);

/*
echo "<h3>File Upload Debugging</h3>";

foreach ($fileInputs as $fileInputName) {
    echo "<hr><h4>Checking file input: $fileInputName</h4>";
    
    if (isset($_FILES[$fileInputName])) {
        echo "File input exists in \$_FILES<br>";
        echo "Error code: " . $_FILES[$fileInputName]['error'] . "<br>";
        
        if ($_FILES[$fileInputName]['error'] == UPLOAD_ERR_OK) {
            echo "✅ Upload error: OK (0)<br>";
            $file = $_FILES[$fileInputName];
            
            echo "File name: " . $file['name'] . "<br>";
            echo "File size: " . $file['size'] . " bytes<br>";
            echo "Temp name: " . $file['tmp_name'] . "<br>";
            
            // Check if temp file exists
            if (file_exists($file['tmp_name'])) {
                echo "✅ Temp file exists<br>";
                echo "Temp file is readable: " . (is_readable($file['tmp_name']) ? 'Yes' : 'No') . "<br>";
            } else {
                echo "❌ Temp file does NOT exist!<br>";
            }
            
            // Check upload directory
            echo "Upload directory: $uploadDir<br>";
            
            if (!file_exists($uploadDir)) {
                echo "❌ Upload directory doesn't exist. Creating...<br>";
                if (mkdir($uploadDir, 0777, true)) {
                    echo "✅ Created upload directory<br>";
                } else {
                    echo "❌ Failed to create upload directory<br>";
                }
            } else {
                echo "✅ Upload directory exists<br>";
            }
            
            echo "Upload directory is writable: " . (is_writable($uploadDir) ? '✅ Yes' : '❌ No') . "<br>";
            
            // Check permissions
            echo "Upload directory permissions: " . substr(sprintf('%o', fileperms($uploadDir)), -4) . "<br>";
            
            // Generate target path
            $fileName = basename($file['name']);
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $uniqueName = uniqid() . '_' . time() . '.' . $fileExtension;
            $targetPath = $uploadDir . $uniqueName;
            
            echo "Target path: $targetPath<br>";
            
            // Check if target path already exists
            if (file_exists($targetPath)) {
                echo "❌ Target file already exists!<br>";
            }
            
            // Try to move the file
            echo "Attempting to move uploaded file...<br>";
            $move_result = move_uploaded_file($file['tmp_name'], $targetPath);
            
            echo "move_uploaded_file() returned: ";
            var_dump($move_result);
            echo "<br>";
            
            if (!$move_result) {
                // Check for specific errors
                echo "Last PHP error: ";
                var_dump(error_get_last());
                echo "<br>";
                
                // Try alternative method
                echo "Trying copy() as alternative...<br>";
                $copy_result = copy($file['tmp_name'], $targetPath);
                echo "copy() returned: ";
                var_dump($copy_result);
                echo "<br>";
                
                if ($copy_result) {
                    echo "✅ File copied successfully (not moved)<br>";
                    // Delete temp file
                    unlink($file['tmp_name']);
                }
            } else {
                echo "✅ File moved successfully!<br>";
            }
            
        } else {
            // Show upload error messages
            $upload_errors = array(
                0 => 'There is no error, the file uploaded with success',
                1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
                2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
                3 => 'The uploaded file was only partially uploaded',
                4 => 'No file was uploaded',
                6 => 'Missing a temporary folder',
                7 => 'Failed to write file to disk.',
                8 => 'A PHP extension stopped the file upload.'
            );
            $error_code = $file['error'];
            echo "❌ Upload error $error_code: " . ($upload_errors[$error_code] ?? 'Unknown error') . "<br>";
        }
    } else {
        echo "❌ File input NOT set in \$_FILES<br>";
    }
}
*/


$validated = true;


if ($_SERVER['REQUEST_METHOD'] == "POST") {

  if(empty($last_name)) {
    $_SESSION['lastNameErr'] = "Last name must not be empty.";
    $validated = false;
  }

  if(empty($first_name)) {
    $_SESSION['firstNameErr'] = "First name must not be empty.";
    $validated = false;
  }


  if(empty($date_of_birth)) {
    $_SESSION['dobErr'] = "You must set your date of birth.";
    $validated = false;
  }

  if(empty($sex)) {
    $_SESSION['sexErr'] = "You must set your sex.";
    $validated = false;
  }

  if(empty($civil_status)) {
    $_SESSION['civilStatusErr'] = "You must set your civil status.";
    $validated = false;
  }

  if(empty($nationality)) {
    $_SESSION['nationalityErr'] = "Nationality must not be empty.";
    $validated = false;
  }
  
  if(empty($pob_city)) {
    $_SESSION['cityErr'] = "City must not be empty.";
    $validated = false;
  }

  if(empty($pob_province)) {
    $_SESSION['provinceErr'] = "Province must not be empty.";
    $validated = false;
  }

  if($same_with_home == 0) {
    if(empty($ha_barangay)) {
      $_SESSION['homeBarangayErr'] = "Barangay must not be empty.";
      $validated = false;
    }

    if(empty($ha_city)) {
      $_SESSION['homeCityErr'] = "Home city must not be empty.";
      $validated = false;
    }

    if(empty($ha_province)) {
      $_SESSION['homeProvinceErr'] = "Home province must not be empty.";
      $validated = false;
    }
  }


  if(empty($phone_number)) {
    $_SESSION['phoneNumberErr'] = "Phone number must not be empty.";
    $validated = false;
  }

  if(empty($email_address)) {
    $_SESSION['emailErr'] = "Email address must not be empty.";
    $validated = false;
  }

  if($validated) {
    if(!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
      }

      foreach ($fileInputs as $fileInputName) {
          if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == UPLOAD_ERR_OK) {
              $file = $_FILES[$fileInputName];
              
              // Validate file size
              if ($file['size'] > $maxFileSize) {
                  die("Error: File $fileInputName is too large. Maximum 5MB.");
              }
              
              // Get file info
              $fileName = basename($file['name']);
              $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                      
              // Validate file type
              if (!in_array($fileExtension, $allowedTypes)) {
                  die("Error: Invalid file type for $fileInputName. Allowed types: " . implode(", ", $allowedTypes));
              }
              
              // Generate unique filename
              $uniqueName = uniqid() . '_' . time() . '.' . $fileExtension;
              $targetPath = $uploadDir . $uniqueName;
              
              
              // Move uploaded file
              if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                  // Store file info in array
                  $uploadedFiles[$fileInputName] = array(
                      'original_name' => $fileName,
                      'saved_name' => $uniqueName,
                      'file_path' => $targetPath,
                      'file_type' => $fileExtension,
                      'file_size' => $file['size']
                  );
              
                  // Also create individual variables for each file
                  ${$fileInputName . '_path'} = $uniqueName; // Creates variables like $working_spouse_signature_path
              }
          }
      }

      $working_spouse_signature_path = isset($uploadedFiles['working-spouse-signature']) ? $uploadedFiles['working-spouse-signature']['saved_name'] : NULL;
      $certification_signature_path = isset($uploadedFiles['certification-signature']) ? $uploadedFiles['certification-signature']['saved_name'] : NULL;
      $right_thumb_path = isset($uploadedFiles['right-thumb']) ? $uploadedFiles['right-thumb']['saved_name'] : NULL;
      $right_index_path = isset($uploadedFiles['right-index']) ? $uploadedFiles['right-index']['saved_name'] : NULL;
      $received_by_path = isset($uploadedFiles['received-by']) ? $uploadedFiles['received-by']['saved_name'] : NULL;
      $received_processed_by_path = isset($uploadedFiles['received-processed-by']) ? $uploadedFiles['received-processed-by']['saved_name'] : NULL;
      $reviewed_by_path = isset($uploadedFiles['reviewed-by']) ? $uploadedFiles['reviewed-by']['saved_name'] : NULL;

    /*
      $sql = "INSERT INTO `personal_data`(`ss_number`, `last_name`, `first_name`, `middle_name`, `suffix`, `date_of_birth`, `sex`, `civil_status`, `tax_id_number`, `nationality`, 
      `religion`, `pob_city`, `pob_province`, `pob_country`, `ha_bldg_name`, `ha_blk_number`, `ha_street_name`, `ha_subdivision`, `ha_barangay`, 
      `ha_city`, `ha_province`, `ha_country`, `phone_number`, `email_address`, `telephone_number`, `father_lname`, `father_fname`, `father_mname`, `father_suffix`, 
      `maiden_lname`, `maiden_fname`, `maiden_mname`, `maiden_suffix`, `spouse-lname`, `spouse-fname`, `spouse-mname`, `spouse_suffix`, `spouse-dob`, `child1-lname`, 
      `child1-fname`, `child1-mname`, `child1-suffix`, `child1-dob`, `child2-lname`, `child2-fname`, `child2-mname`, `child2-suffix`, `child2-dob`, `child3-lname`, 
      `child3-fname`, `child3-mname`, `child3-suffix`, `child3-dob`, `child4-lname`, `child4-fname`, `child4-mname`, `child4-suffix`, `child4-dob`, `child5-lname`, 
      `child5-fname`, `child5-mname`, `child5-suffix`, `child5-dob`, `other-beneficiary1-lname`, `other-beneficiary1-fname`, `other-beneficiary1-mname`, `other-beneficiary1-suffix`, 
      `other-beneficiary1-relationship`, `other-beneficiary1-dob`, `other-beneficiary2-lname`, `other-beneficiary2-fname`, `other-beneficiary2-mname`, `other-beneficiary2-suffix`, 
      `other-beneficiary2-relationship`, `other-beneficiary2-dob`, `profession`, `year_started`, `monthly_earnings`, `foreign_address`, `ofw_monthly_earnings`, `flexi_fund`, 
      `ss_ref_no`, `monthly_income`, `working_spouse_signature_path`, `certification_signature_path`, `certification_date`, `right_thumb_path`, `right_index_path`, `business_code`, 
      `ss_contribution`, `start_of_payment`, `working_spouse_msc`, `flexi_fund_application`, `received_by_path`, `receive_datetime`, `received_processed_by_path`, 
      `process_datetime`, `reviewed_by_path`, `review_datetime`) 
      VALUES (
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
      ?, ?, ?, ?, ?, ?, ?, ?, ?
      )";
    */
    
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    try {
      
      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

      $conn = new mysqli($host, $username, $password, $database);

        // Check connection
      if ($conn->connect_error) {
        error_log("MySQLi Connection Failed: " . $conn->connect_error);
        die("Connection failed: " . $conn->connect_error);
      } else {
        $stmt = $conn->prepare($sql);
        $pobStmt = $conn->prepare($pobQuery);
        $homeAddrStmt = $conn->prepare($homeAddrQuery);
        $fatherNameStmt = $conn->prepare($fatherNameQuery);
        $maidenNameStmt = $conn->prepare($maidenNameQuery);
        $spouseNameStmt = $conn->prepare($spouseNamesQuery);
        $childrenNameStmt = $conn->prepare($childrenNamesQuery);
        $otherBenNameStmt = $conn->prepare($otherBenNamesQuery);
        $selfEmployedStmt = $conn->prepare($selfEmployedsQuery);
        $ofwStmt = $conn->prepare($ofwQuery);
        $nwsStmt = $conn->prepare($nwsQuery);
        $certificationStmt = $conn->prepare($certificationQuery);
        $ssInfoStmt = $conn->prepare($ssInfoQuery);
        
        if (!$stmt) {
          die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
          "ssssssssssssss",
          $ss_number, $last_name, $first_name, $middle_name, $suffix, $date_of_birth, $sex, $civil_status, $tax_id_number, $nationality, $religion, $phone_number, $email_address, $telephone_number,
        );

        // Execute
        if ($stmt->execute()) {
          $lastId = $stmt->insert_id;

          $pobStmt->bind_param(
            "isss",
            $lastId, $pob_city, $pob_province, $pob_country
          );
          $pobStmt->execute();

          $homeAddrStmt->bind_param(
            "issssssss",
            $lastId, $ha_unitno_and_bldg_name, $ha_houselot_and_blkno, $ha_street_name, $ha_subdivision, $ha_barangay, $ha_city, $ha_province, $ha_country
          );
          $homeAddrStmt->execute();

          $fatherNameStmt->bind_param(
            "issss",
            $lastId, $father_last_name, $father_first_name, $father_middle_name, $father_suffix
          );
          $fatherNameStmt->execute();

          $maidenNameStmt->bind_param(
            "issss",
            $lastId, $maiden_last_name, $maiden_first_name, $maiden_middle_name, $maiden_suffix
          );
          $maidenNameStmt->execute();

          $spouseNameStmt->bind_param(
            "isssss",
            $lastId, $spouse_last_name, $spouse_first_name, $spouse_middle_name, $spouse_suffix, $spouse_date_of_birth
          );
          $spouseNameStmt->execute();

          $childrenNameStmt->bind_param(
            "isssss",
            $lastId, $child1_last_name, $child1_first_name, $child1_middle_name, $child1_suffix, $child1_date_of_birth
          );
          $childrenNameStmt->execute();

          $childrenNameStmt->bind_param(
            "isssss",
            $lastId, $child2_last_name, $child2_first_name, $child2_middle_name, $child2_suffix, $child2_date_of_birth
          );
          $childrenNameStmt->execute();

          $childrenNameStmt->bind_param(
            "isssss",
            $lastId, $child3_last_name, $child3_first_name, $child3_middle_name, $child3_suffix, $child3_date_of_birth
          );
          $childrenNameStmt->execute();

          $childrenNameStmt->bind_param(
            "isssss",
            $lastId, $child4_last_name, $child4_first_name, $child4_middle_name, $child4_suffix, $child4_date_of_birth
          );
          $childrenNameStmt->execute();

          $childrenNameStmt->bind_param(
            "isssss",
            $lastId, $child5_last_name, $child5_first_name, $child5_middle_name, $child5_suffix, $child5_date_of_birth
          );
          $childrenNameStmt->execute();

          $otherBenNameStmt->bind_param(
            "issssss",
            $lastId, $other_beneficiary1_last_name, $other_beneficiary1_first_name, $other_beneficiary1_middle_name, $other_beneficiary1_suffix, $other_beneficiary1_relationship, $other_beneficiary1_date_of_birth
          );
          $otherBenNameStmt->execute();

          $otherBenNameStmt->bind_param(
            "issssss",
            $lastId, $other_beneficiary2_last_name, $other_beneficiary2_first_name, $other_beneficiary2_middle_name, $other_beneficiary2_suffix, $other_beneficiary2_relationship, $other_beneficiary1_date_of_birth
          );
          $otherBenNameStmt->execute();

          $selfEmployedStmt->bind_param(
            "isss",
            $lastId, $profession, $year_started, $monthly_earnings
          );
          $selfEmployedStmt->execute();

          $ofwStmt->bind_param(
            "isss",
            $lastId, $foreign_address, $ofw_monthly_earnings, $flexi_fund
          );
          $ofwStmt->execute();

          $nwsStmt->bind_param(
            "isss",
            $lastId, $ss_ref_no, $monthly_income, $working_spouse_signature_path
          );
          $nwsStmt->execute();

          $certificationStmt->bind_param(
            "issss",
            $lastId, $certification_signature_path, $certification_date, $right_thumb_path, $right_index_path
          );
          $certificationStmt->execute();

          $ssInfoStmt->bind_param(
            "issssssssssss",
            $lastId, $business_code, $ss_contribution, $start_of_payment, $working_spouse_msc, $approved_msc, $flexi_fund_application, $received_by_path, $receive_datetime, $received_processed_by_path, $process_datetime, $reviewed_by_path, $review_datetime
          );
          $ssInfoStmt->execute();

          $_SESSION['successMessage'] = "Form submitted successfully!";
          header('Location: ../index.php');
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
      }
    } catch (Exception $e) {
      echo $e->getMessage();
    }
  } else {
    header('Location: ../pages/register.php'); 

    // Add error messages as sessions here
  }
} 


