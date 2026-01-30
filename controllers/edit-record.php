<?php
session_start();

$recordId = $_GET['id'];

$host = "localhost";
$username = "root";
$password = "";
$database = "ss_form";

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
        
        $getChildrenQuery = "SELECT id FROM children_names WHERE personal_info_id = " . $recordId;
        $getOtherBeneficiariesQuery = "SELECT id FROM other_beneficiary_names WHERE personal_info_id = " . $recordId;

        $childrenResult = $conn->query($getChildrenQuery);
        $otherBeneficiariesResult = $conn->query($getOtherBeneficiariesQuery);
        $childrenData = $childrenResult->fetch_all();
        $otherBeneficiariesData = $otherBeneficiariesResult->fetch_all();


        $sql = "UPDATE personal_infos SET 
          ss_number = '$ss_number', last_name = '$last_name', first_name = '$first_name', middle_name = '$middle_name', suffix = '$suffix', date_of_birth = '$date_of_birth', sex = '$sex', civil_status = '$civil_status', tax_id_number = '$tax_id_number', nationality = '$nationality', religion = '$religion', phone_number = '$phone_number', email_address = '$email_address', telephone_number = '$telephone_number' 
          WHERE id = " . $recordId;

        $pobQuery = "UPDATE place_of_births SET 
          city = '$pob_city', province = '$pob_province', country = '$pob_country'
          WHERE personal_info_id = " . $recordId;

        $homeAddrQuery = "UPDATE home_addresses SET
        unitno_and_bldgname = '$ha_unitno_and_bldg_name', houselot_and_blkno = '$ha_houselot_and_blkno', street_name = '$ha_street_name', subdivision = '$ha_subdivision', barangay = '$ha_barangay', city = '$ha_city', province = '$ha_province', country = '$ha_country'
        WHERE personal_info_id = " . $recordId;

        $fatherNameQuery = "UPDATE father_names SET
        last_name = '$father_last_name', first_name = '$father_first_name', middle_name = '$father_middle_name', suffix = '$father_suffix'
        WHERE personal_info_id = " . $recordId;

        $maidenNameQuery = "UPDATE maiden_names SET 
        last_name = '$maiden_last_name', first_name = '$maiden_first_name', middle_name = '$maiden_middle_name', suffix = '$maiden_suffix'
        WHERE personal_info_id = " . $recordId;

        $spouseNamesQuery = "UPDATE spouse_names SET
        last_name = '$spouse_last_name', first_name = '$spouse_first_name', middle_name = '$spouse_middle_name', suffix = '$spouse_suffix', date_of_birth = '$spouse_date_of_birth'
        WHERE personal_info_id = " . $recordId;

        $childrenNamesQuery1 = "UPDATE children_names SET
        last_name = '$child1_last_name', first_name = '$child1_first_name', middle_name = '$child1_middle_name', suffix = '$child1_suffix', date_of_birth = '$child1_date_of_birth'
        WHERE id = " . $childrenData[0][0];

        $childrenNamesQuery2 = "UPDATE children_names SET
        last_name = '$child2_last_name', first_name = '$child2_first_name', middle_name = '$child2_middle_name', suffix = '$child2_suffix', date_of_birth = '$child2_date_of_birth'
        WHERE id = " . $childrenData[1][0];

        $childrenNamesQuery3 = "UPDATE children_names SET
        last_name = '$child3_last_name', first_name = '$child3_first_name', middle_name = '$child3_middle_name', suffix = '$child3_suffix', date_of_birth = '$child3_date_of_birth'
        WHERE id = " . $childrenData[2][0];

        $childrenNamesQuery4 = "UPDATE children_names SET
        last_name = '$child4_last_name', first_name = '$child4_first_name', middle_name = '$child4_middle_name', suffix = '$child4_suffix', date_of_birth = '$child4_date_of_birth'
        WHERE id = " . $childrenData[3][0];

        $childrenNamesQuery5 = "UPDATE children_names SET
        last_name = '$child5_last_name', first_name = '$child5_first_name', middle_name = '$child5_middle_name', suffix = '$child5_suffix', date_of_birth = '$child5_date_of_birth'
        WHERE id = " . $childrenData[4][0];

        $otherBenNamesQuery1 = "UPDATE other_beneficiary_names SET 
        last_name = '$other_beneficiary1_last_name', first_name = '$other_beneficiary1_first_name', middle_name = '$other_beneficiary1_middle_name', suffix = '$other_beneficiary1_suffix', relationship = '$other_beneficiary1_relationship', date_of_birth = '$other_beneficiary1_date_of_birth'
        WHERE id = " . $otherBeneficiariesData[0][0];

        $otherBenNamesQuery2 = "UPDATE other_beneficiary_names SET 
        last_name = '$other_beneficiary2_last_name', first_name = '$other_beneficiary2_first_name', middle_name = '$other_beneficiary2_middle_name', suffix = '$other_beneficiary2_suffix', relationship = '$other_beneficiary2_relationship', date_of_birth = '$other_beneficiary2_date_of_birth'
        WHERE id = " . $otherBeneficiariesData[1][0];

        $selfEmployedsQuery = "UPDATE self_employeds SET
        profession = '$profession', year_started = '$year_started', monthly_earnings = '$monthly_earnings'
        WHERE personal_info_id = " . $recordId;

        $ofwQuery = "UPDATE overseas_filipino_workers SET
        foreign_address = '$foreign_address', monthly_earnings = '$ofw_monthly_earnings', flexi_fund = '$flexi_fund'
        WHERE personal_info_id = " . $recordId;

        $nwsQuery = "UPDATE non_working_spouse SET
        ss_ref_no = '$ss_ref_no', monthly_income = '$monthly_income', signature_path = '$working_spouse_signature_path'
        WHERE personal_info_id = " . $recordId;

        $certificationQuery = "UPDATE certification SET
        certification_signature_path = '$certification_signature_path', certification_date = '$certification_date', right_thumb_path = '$right_thumb_path', right_index_path = '$right_index_path'
        WHERE personal_info_id = " . $recordId;

        $ssInfoQuery = "UPDATE ss_info SET
        business_code = '$business_code', ss_contribution = '$ss_contribution', start_of_payment = '$start_of_payment', working_spouse_msc = '$working_spouse_msc', approved_msc = '$approved_msc', flexi_fund_app = '$flexi_fund_application', receivedby_signature_path = '$received_by_path', receivedby_datetime = '$receive_datetime', receivedprocessedby_signature_path = '$received_processed_by_path', receivedprocessedby_datetime = '$receive_datetime', reviewedby_signature_path = '$reviewed_by_path', reviewedby_datetime = '$review_datetime'
        WHERE personal_info_id = " . $recordId;

        $stmt = $conn->prepare($sql);
        $pobStmt = $conn->prepare($pobQuery);
        $haStmt = $conn->prepare($homeAddrQuery);
        $fnStmt = $conn->prepare($fatherNameQuery);
        $mnStmt = $conn->prepare($maidenNameQuery);
        $snStmt = $conn->prepare($spouseNamesQuery);
        $cnStmt1 = $conn->prepare($childrenNamesQuery1);
        $cnStmt2 = $conn->prepare($childrenNamesQuery2);
        $cnStmt3 = $conn->prepare($childrenNamesQuery3);
        $cnStmt4 = $conn->prepare($childrenNamesQuery4);
        $cnStmt5 = $conn->prepare($childrenNamesQuery5);
        $obStmt1 = $conn->prepare($otherBenNamesQuery1);
        $obStmt2 = $conn->prepare($otherBenNamesQuery2);
        $seStmt = $conn->prepare($selfEmployedsQuery);
        $ofwStmt = $conn->prepare($ofwQuery);
        $nwsStmt = $conn->prepare($nwsQuery);
        $certificationStmt = $conn->prepare($certificationQuery);
        $ssInfoStmt = $conn->prepare($ssInfoQuery);
        
        if (!$stmt) {
          die("Prepare failed: " . $conn->error);
        }

        // Execute
        if ($stmt->execute()) {
          $pobStmt->execute();
          $haStmt->execute();
          $fnStmt->execute();
          $mnStmt->execute();
          $snStmt->execute();
          $cnStmt1->execute();
          $cnStmt2->execute();
          $cnStmt3->execute();
          $cnStmt4->execute();
          $cnStmt5->execute();
          $obStmt1->execute();
          $obStmt2->execute();
          $seStmt->execute();
          $ofwStmt->execute();
          $nwsStmt->execute();
          $certificationStmt->execute();
          $ssInfoStmt->execute();

          $_SESSION['successMessage'] = "Form updated successfully!";
          header("Location: ../pages/edit-registrant.php?id=" . $recordId);
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
      }
    } catch (Exception $e) {
      echo $e->getMessage();
    }
  } else {
    header("Location: ../pages/edit-registrant.php?id=". $recordId); 

    // Add error messages as sessions here
  }
}
