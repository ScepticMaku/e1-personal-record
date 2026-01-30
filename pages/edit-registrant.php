<?php

session_start();

$recordId = $_GET['id'];
$successMessage = $_SESSION['successMessage'];

$host = "localhost";
$username = "root";
$password = "";
$database = "ss_form";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error) {
  die('Connection Failed: '. $conn->connect_error);
}

$query = "SELECT pi.ss_number, pi.last_name, pi.first_name, pi.middle_name, pi.suffix, pi.date_of_birth, pi.sex, pi.civil_status, pi.tax_id_number, pi.nationality, pi.religion, pi.phone_number, pi.email_address, pi.telephone_number,
  pob.city as pob_city, pob.province as pob_province, pob.country as pob_country,
  ha.unitno_and_bldgname, ha.houselot_and_blkno, ha.street_name, ha.subdivision, ha.barangay, ha.city as ha_city, ha.province as ha_province, ha.country as ha_country,
  fn.last_name as fn_last_name, fn.first_name as fn_first_name, fn.middle_name as fn_middle_name, fn.suffix as fn_suffix,
  mn.last_name as mn_last_name, mn.first_name as mn_first_name, mn.middle_name as mn_middle_name, mn.suffix as mn_suffix,
  sn.last_name as sn_last_name, sn.first_name as sn_first_name, sn.middle_name as sn_middle_name, sn.suffix as sn_suffix, sn.date_of_birth as sn_date_of_birth,
  se.profession as se_profession, se.year_started as se_year_started, se.monthly_earnings as se_monthly_earnings,
  ofw.foreign_address as ofw_foreign_address, ofw.monthly_earnings as ofw_monthly_earnings, ofw.flexi_fund as ofw_flexi_fund,
  nws.ss_ref_no as nws_ss_ref_no, nws.monthly_income as nws_monthly_income,
  c.certification_date as c_certification_date,
  ss.business_code, ss.ss_contribution, ss.start_of_payment, ss.working_spouse_msc, ss.approved_msc, ss.flexi_fund_app, ss.receivedby_datetime, ss.receivedprocessedby_datetime, ss.reviewedby_datetime
  FROM personal_infos pi 
  INNER JOIN place_of_births pob on pi.id = pob.personal_info_id 
  INNER JOIN home_addresses ha on pi.id = ha.personal_info_id
  INNER JOIN father_names fn on pi.id = fn.personal_info_id
  INNER JOIN maiden_names mn on pi.id = mn.personal_info_id
  INNER JOIN spouse_names sn on pi.id = sn.personal_info_id
  INNER JOIN children_names cn on pi.id = cn.personal_info_id
  INNER JOIN self_employeds se on pi.id = se.personal_info_id
  INNER JOIN overseas_filipino_workers ofw on pi.id = ofw.personal_info_id
  INNER JOIN non_working_spouse nws on pi.id = nws.personal_info_id
  INNER JOIN certification c on pi.id = c.personal_info_id
  INNER JOIN ss_info ss on pi.id = ss.personal_info_id
  WHERE pi.id = " . $recordId;

$childrenQuery = "SELECT cn.last_name as cn_last_name, cn.first_name as cn_first_name, cn.middle_name as cn_middle_name, cn.suffix as cn_suffix, cn.date_of_birth as cn_date_of_birth
  FROM children_names cn WHERE personal_info_id = " . $recordId;

$otherBeneficiariesQuery = "SELECT ob.last_name as ob, ob.first_name as ob_first_name, ob.middle_name as ob_middle_name, ob.suffix as ob_suffix, ob.relationship as ob_relationship, ob.date_of_birth as ob_date_of_birth
  FROM other_beneficiary_names ob WHERE personal_info_id = " . $recordId;

$result = $conn->query($query);
$childrenResult = $conn->query($childrenQuery);
$obResult = $conn->query($otherBeneficiariesQuery);
$data = $result->fetch_assoc();
$childrenData = $childrenResult->fetch_all();
$obData = $obResult->fetch_all();

// var_dump($data);

$ssNumber = $data['ss_number'];
$lastName = $data['last_name'];
$firstName = $data['first_name'];
$middleName = $data['middle_name'];
$suffix = $data['suffix'];
$dateOfBirth = $data['date_of_birth'];
$sex = $data['sex'];
$isMale = ($sex == "Male") ? "checked" : "";
$isFemale = ($sex == "Female") ? "checked" : "";
$civilStatus = $data['civil_status'];
$isSingle = ($civilStatus == "Single") ? "checked" : "";
$isMarried = ($civilStatus == "Married") ? "checked" : "";
$isWidowed = ($civilStatus == "Widowed") ? "checked" : "";
$isLegallySeparated = ($civilStatus == "Separated") ? "checked" : "";
$isOthers = ($civilStatus == "Single" || $civilStatus == "Married" || $civilStatus == "Widowed" || $civilStatus == "Separated") ? "" : "checked";
$civilStatusField = ($civilStatus == "Single" || $civilStatus == "Married" || $civilStatus == "Widowed" || $civilStatus == "Separated") ? "" : $civilStatus;
$taxId = $data['tax_id_number'];
$nationality = $data['nationality'];
$religion = $data['religion'];
$phoneNumber = $data['phone_number'];
$emailAddress = $data['email_address'];
$telephoneNumber = $data['telephone_number'];
$pobCity = $data['pob_city'];
$pobProvince = $data['pob_province'];
$pobCountry = $data['pob_country'];
$haUnitnoAndBldgName = $data['unitno_and_bldgname'];
$haHouselotAndBlkNo = $data['houselot_and_blkno'];
$haStreetName = $data['street_name'];
$haSubdivision = $data['subdivision'];
$haBarangay = $data['barangay'];
$haCity = $data['ha_city'];
$haProvince = $data['ha_province'];
$haCountry = $data['ha_country'];
$fnLastName = $data['fn_last_name'];
$fnFirstName = $data['fn_first_name'];
$fnMiddleName = $data['fn_middle_name'];
$fnSuffix = $data['fn_suffix'];
$mnLastName = $data['mn_last_name'];
$mnFirstName = $data['mn_first_name'];
$mnMiddleName = $data['mn_middle_name'];
$mnSuffix = $data['mn_suffix'];
$snLastName = $data['sn_last_name'];
$snFirstName = $data['sn_first_name'];
$snMiddleName = $data['sn_middle_name'];
$snSuffix = $data['sn_suffix'];
$snDob = $data['sn_date_of_birth'];
$cnLastName1 = $childrenData[0][0];
$cnFirstName1 = $childrenData[0][1];
$cnMiddleName1 = $childrenData[0][2];
$cnSuffix1 = $childrenData[0][3];
$cnDob1 = $childrenData[0][4];
$cnLastName2 = $childrenData[1][0];
$cnFirstName2 = $childrenData[1][1];
$cnMiddleName2 = $childrenData[1][2];
$cnSuffix2 = $childrenData[0][1];
$cnDob2 = $childrenData[1][4];
$cnLastName3 = $childrenData[2][0];
$cnFirstName3 = $childrenData[2][1];
$cnMiddleName3 = $childrenData[2][2];
$cnSuffix3 = $childrenData[2][3];
$cnDob3 = $childrenData[2][4];
$cnLastName4 = $childrenData[3][0];
$cnFirstName4 = $childrenData[3][1];
$cnMiddleName4 = $childrenData[3][2];
$cnSuffix4 = $childrenData[3][3];
$cnDob4 = $childrenData[3][4];
$cnLastName5 = $childrenData[4][0];
$cnFirstName5 = $childrenData[4][1];
$cnMiddleName5 = $childrenData[4][2];
$cnSuffix5 = $childrenData[4][3];
$cnDob5 = $childrenData[4][4];
$obLastName1 = $obData[0][0];
$obFirstName1 = $obData[0][1];
$obMiddleName1 = $obData[0][2];
$obSuffix1 = $obData[0][3];
$obRelationship1 = $obData[0][4];
$obDob1 = $obData[0][5];
$obLastName2 = $obData[1][0];
$obFirstName2 = $obData[1][1];
$obMiddleName2 = $obData[1][2];
$obSuffix2 = $obData[1][3];
$obRelationship2 = $obData[1][4];
$obDob2 = $obData[1][5];
$seProfession = $data['se_profession'];
$seYearStarted = $data['se_year_started'];
$seMonthlyEarnings = $data['se_monthly_earnings'];
$ofwForeignAddress = $data['ofw_foreign_address'];
$ofwMonthlyEarnings = $data['ofw_monthly_earnings'];
$ofwFlexiFund = $data['ofw_flexi_fund'];
$isFlexiApproved = ($ofwFlexiFund == 'yes') ? "checked" : "";
$isFlexiDenied = ($ofwFlexiFund == 'no') ? "checked" : "";
$nwsSsRefNo = $data['nws_ss_ref_no'];
$nwsMonthlyIncome = $data['nws_monthly_income'];
$cCertificationDate = $data['c_certification_date'];
$businessCode = $data['business_code'];
$ssContribution = $data['ss_contribution'];
$startOfPayment = $data['start_of_payment'];
$workingSpouseMsc = $data['working_spouse_msc'];
$approvedMsc = $data['approved_msc'];
$flexiFundApp = $data['flexi_fund_app'];
$isApproved = ($flexiFundApp == "approved") ? "checked" : "";
$isDenied = ($flexiFundApp == "denied") ? "checked" : "";
$receiveDateTime = $data['receivedby_datetime'];
$processDateTime = $data['receivedprocessedby_datetime'];
$reviewDateTime = $data['reviewedby_datetime'];

$lastNameErr = $_SESSION['lastNameErr'];
$firstNameErr = $_SESSION['firstNameErr'];
$dobErr = $_SESSION['dobErr'];
$sexErr = $_SESSION['sexErr'];
$civilStatusErr = $_SESSION['civilStatusErr'];
$nationalityErr = $_SESSION['nationalityErr'];
$cityErr = $_SESSION['cityErr'];
$provinceErr = $_SESSION['provinceErr'];
$homeBarangayErr = $_SESSION['homeBarangayErr'];
$homeCityErr = $_SESSION['homeCityErr'];
$homeProvinceErr = $_SESSION['homeProvinceErr'];
$phoneNumberErr = $_SESSION['phoneNumberErr'];
$emailErr = $_SESSION['emailErr']; 

session_destroy();

?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Form</title>
  <link rel="stylesheet" href="../style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
</head>
<body>
  <main>
      <a href="../index.php">Home</a>
      <?php
      if($successMessage) {
      ?>
      <div class="success-message-container">
          <h2><?php echo $successMessage ?></h2>
          <?php
          }
        ?>
      </div>
    <div class="form">
        <form action="../controllers/edit-record.php?id=<?php echo $recordId ?>"  method="post" enctype="multipart/form-data"> 
        <div class="personal-data">
          <div class="part-one-title">
            <h3>PART I. TO BE FILLED OUT BY THE REGISTRANT</h3>
          </div>
          <div class="personal-data-header">
            <h1>PERSONAL DATA</h1>
          </div>
          <div class="personal-data-content">
            <div class="personal-data-left">
              <div>
                <h2>SS Number</h2>
              </div>
              <div class="personal-data-left-field">
                  <input type="text" id="ss-number" name="ss-number" value="<?php echo $ssNumber ?>">
              </div>
              <h2>Name</h2>
              <div class="personal-data-left-fields">
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($lastNameErr) {
                      ?>
                      <span class="required"><?php echo $lastNameErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="last-name" name="last-name" placeholder="Last name" value="<?php echo $lastName ?>"/>
                </div>
                <div class="required-fields">
                  <div>
                    <span class="required" id="required">*</span>
                      <?php 
                      if($firstNameErr) {
                      ?>
                      <span class="required"><?php echo $firstNameErr?></span> 
                      <?php
                      }
                      ?>
                  </div>
                    <input type="text" id="first-name" name="first-name" placeholder="First name" value="<?php echo $firstName ?>"/>
                </div>
                  <input type="text" id="middle-name" name="middle-name" placeholder="Middle name" value="<?php echo $middleName ?>" />
                  <input type="text" id="suffix" name="suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $suffix ?>"/>
              </div>
              <h2>Date of birth</h2>
              <div class="personal-data-left-field">
                <div class="required-fields">
                  <div>
                    <span class="required" id="required">*</span>
                      <?php 
                      if($dobErr) {
                      ?>
                      <span class="required"><?php echo $dobErr?></span> 
                      <?php
                      }
                      ?>
                  </div>
                    <input type="date" id="date-of-birth" name="date-of-birth" value="<?php echo $dateOfBirth ?>"/>
                </div>
              </div>
              <h2>Sex</h2>
              <div class="required-fields">
                  <div>
                    <span class="required" id="required">*</span>
                      <?php 
                      if($sexErr) {
                      ?>
                      <span class="required"><?php echo $sexErr ?></span> 
                      <?php
                      }
                      ?>
                  </div>
                  <div class="personal-data-left-checkboxes">
                    <div>
                      <input type="radio" id="male" name="sex" value="Male" <?php echo $isMale ?> />
                      <label for="gender">Male</label>
                    </div>
                    <div>
                      <input type="radio" id="female" name="sex" value="Female" <?php echo $isFemale ?> />
                      <label for="gender">Female</label>
                    </div>
                  </div>
              </div>
              <h2>Civil Status</h2>
                <div class="required-fields">
                  <div>
                    <span class="required" id="required">*</span>
                      <?php 
                      if($civilStatusErr) {
                      ?>
                      <span class="required"><?php echo $civilStatusErr ?></span> 
                      <?php
                      }
                      ?>
                  </div>
                  <div class="personal-data-left-checkboxes">
                    <div> <input type="radio" id="single" name="civil-status-radio" value="Single" <?php echo $isSingle ?>/>
                      <label for="single">Single</label>
                    </div>
                    <div>
                      <input type="radio" id="married" name="civil-status-radio" value="Married" <?php echo $isMarried ?>/>
                      <label for="married">Married</label>
                    </div>
                    <div>
                      <input type="radio" id="widowed" name="civil-status-radio" value="Widowed" <?php echo $isWidowed ?>/>
                      <label for="widowed">Widowed</label>
                    </div>
                    <div>
                      <input type="radio" id="legally-separated" name="civil-status-radio" value="Legally Separated" <?php echo $isLegallySeparated ?> />
                      <label for="legally-separated">Legally Separated</label>
                    </div>
                    <div>
                      <input type="radio" id="others" name="civil-status-radio" value="Others" <?php echo $isOthers ?>/>
                      <label for="others">Others</label>
                    </div>
                    <input type="text" id="civil-status-field" name="civil-status-field" value="<?php echo $civilStatusField ?>" />
                  </div>
                </div>
              <div>
                <h2>Tax Identification Number</h2>
                <p>(if any)</p>
              </div>
              <div class="personal-data-left-field">
                  <input type="text" id="tax-id-number" name="tax-id-number" value="<?php echo $taxId ?>"/>
              </div>
              <h2>Nationality</h2>
              <div class="personal-data-left-field">
                <div class="required-fields">
                  <div>
                    <span class="required" id="required">*</span>
                    <?php 
                    if($nationalityErr) {
                    ?>
                    <span class="required"><?php echo $nationalityErr?></span> 
                    <?php
                    }
                    ?>
                  </div>
                    <input type="text" id="nationality" name="nationality" value="<?php echo $nationality ?>"/>
                </div>
              </div>
              <h2>Religion</h2>
              <div class="personal-data-left-field">
                  <input type="text" id="religion" name="religion" value="<?php echo $religion ?>"/>
              </div>
              <div>
                <h2>Place of Birth</h2>
                <div>
                    <input type="checkbox" id="same-with-home" name="same-with-home" />
                  <label for="same-with-home">Same with Home Address?</label>
                </div>
              </div>
              <div class="personal-data-left-fields">
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($cityErr) {
                      ?>
                      <span class="required"><?php echo $cityErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="pob-city" name="pob-city" placeholder="City/Municipality e.g., City of Talisay" value="<?php echo $pobCity ?>"/>
                </div>
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($provinceErr) {
                      ?>
                      <span class="required"><?php echo $provinceErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="pob-province" name="pob-province" placeholder="Province" value="<?php echo $pobProvince ?>"/>
                </div>
                <label>(if born outside Philippines enter country instead of province)</label>
                <input type="text" id="pob-country" name="pob-country" placeholder="Country" value="<?php echo $pobCountry ?>"/>
              </div>
            </div>
              <div class="personal-data-right">
              <div id="home-address-title">
                  <h2>Home Address</h2>
              </div>
              <div class="personal-data-left-fields" id="home-address-fields">
                  <input type="text" id="ha-unitno-and-bldg-name" name="ha-unino-and-bldg-name" placeholder="RM./FLR./UNIT NO. & BLDG. NAME" value="<?php echo $haUnitnoAndBldgName ?>"/>
                  <input type="text" id="ha-houselot-and-blkno" name="ha-houselot-and-blkno" placeholder="HOUSE/LOT & BLK. NO." value="<?php echo $haHouselotAndBlkNo ?>"/>
                  <input type="text" id="ha-street-name" name="ha-street-name" placeholder="Street Name" value="<?php echo $haStreetName ?>"/>
                  <input type="text" id="ha-subdivision" name="ha-subdivision" placeholder="Subdivision" value="<?php echo $haSubdivision ?>"/>
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($homeBarangayErr) {
                      ?>
                      <span class="required"><?php echo $homeBarangayErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="ha-barangay" name="ha-barangay" placeholder="Barangay/District/Locality" value="<?php echo $haBarangay ?>"/>
                </div>
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($homeCityErr) {
                      ?>
                      <span class="required"><?php echo $homeCityErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="ha-city" name="ha-city" placeholder="City/Municipality e.g., City of Talisay" value="<?php echo $haCity ?>"/>
                </div>
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($homeProvinceErr) {
                      ?>
                      <span class="required"><?php echo $homeProvinceErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="ha-province" name="ha-province" placeholder="Province" value="<?php echo $haProvince ?>"/>
                </div>
                <label>(if born outside Philippines enter country instead of province)</label>
                  <input type="text" id="ha-country" name="ha-country" placeholder="Country" value="<?php echo $haCountry ?>"/>
              </div>
              <h2>Mobile/Cellphone Number</h2>
              <div class="personal-data-left-field">
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($phoneNumberErr) {
                      ?>
                      <span class="required"><?php echo $phoneNumberErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="phone-number" name="phone-number" value="<?php echo $phoneNumber ?>"/>
                </div>
              </div>
              <h2>E-Mail Address</h2>
              <div class="personal-data-left-field">
                <div class="required-fields">
                    <div>
                      <span class="required" id="required">*</span>
                      <?php 
                      if($emailErr) {
                      ?>
                      <span class="required"><?php echo $emailErr?></span> 
                      <?php
                      }
                      ?>
                    </div>
                    <input type="text" id="email-address" name="email-address" value="<?php echo $emailAddress ?>"/>
                </div>
              </div>
              <h2>Telephone Number</h2>
              <div class="personal-data-left-field">
              <input type="text" id="telephone-number" name="telephone-number" placeholder="Country Code + Area Code + Tel No." value="<?php echo $telephoneNumber ?>"/>
              </div>
              <h2>Father's Name</h2>
              <div class="personal-data-left-fields">
                <input type="text" id="father-last-name" name="father-last-name" placeholder="Last name" value="<?php echo $fnLastName ?>"/>
                <input type="text" id="father-first-name" name="father-first-name" placeholder="First name" value="<?php echo $fnFirstName ?>"/>
                <input type="text" id="father-middle-name" name="father-middle-name" placeholder="Middle name" value="<?php echo $fnMiddleName ?>"/>
                <input type="text" id="father-suffix" name="father-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $fnSuffix ?>"/>
              </div>
              <h2>Mother's Maiden Name</h2>
              <div class="personal-data-left-fields">
                <input type="text" id="maiden-last-name" name="maiden-last-name" placeholder="Last name" value="<?php echo $mnLastName ?>"/>
                <input type="text" id="maiden-first-name" name="maiden-first-name" placeholder="First name" value="<?php echo $mnFirstName ?>"/>
                <input type="text" id="maiden-middle-name" name="maiden-middle-name" placeholder="Middle name" value="<?php echo $mnMiddleName ?>"/>
                <input type="text" id="maiden-suffix" name="maiden-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $mnSuffix ?>"/>
              </div>
            </div>
          </div>
        </div>
        <div class="beneficiaries">
          <div class="beneficiaries-header">
            <h1>DEPENDENT(S)/BENEFICIARY/IES</h1>
          </div>
          <div class="beneficiaries-content">
            <h2>Spouse</h2>
            <div class="beneficiaries-fields">
              <input type="text" id="spouse-last-name" name="spouse-last-name" placeholder="Last name" value="<?php echo $snLastName ?>"/>
              <input type="text" id="spouse-first-name" name="spouse-first-name" placeholder="First name" value="<?php echo $snFirstName ?>"/>
              <input type="text" id="spouse-middle-name" name="spouse-middle-name" placeholder="Middle name" value="<?php echo $snMiddleName ?>"/>
              <input type="text" id="spouse-suffix" name="spouse-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $snSuffix ?>"/>
            </div>
            <h2>Date of birth</h2>
            <div class="personal-data-left-field">
              <input type="date" id="spouse-date-of-birth" name="spouse-date-of-birth" value="<?php echo $snDob ?>"/>
            </div>
            <div>
              <h2>Child/ren</h2>
            </div>
            <div class="children-fields">
              <div>
                <div class="children-field">
                  <label>(1)</label>
                  <div class="children-input-field">
                    <input type="text" id="child1-last-name" name="child1-last-name" placeholder="Last name" value="<?php echo $cnLastName1 ?>"/>
                    <input type="text" id="child1-first-name" name="child1-first-name" placeholder="First name" value="<?php echo $cnFirstName1 ?>"/>
                    <input type="text" id="child1-middle-name" name="child1-middle-name" placeholder="Middle name" value="<?php echo $cnMiddleName1 ?>"/>
                    <input type="text" id="child1-suffix" name="child1-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $cnSuffix1 ?>"/>
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child1-date-of-birth" name="child1-date-of-birth" value="<?php echo $cnDob1 ?>"/>
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(2)</label>
                  <div class="children-input-field">
                    <input type="text" id="child2-last-name" name="child2-last-name" placeholder="Last name" value="<?php echo $cnLastName2 ?>"/>
                    <input type="text" id="child2-first-name" name="child2-first-name" placeholder="First name" value="<?php echo $cnFirstName2 ?>"/>
                    <input type="text" id="child2-middle-name" name="child2-middle-name" placeholder="Middle name" value="<?php echo $cnMiddleName2 ?>"/>
                    <input type="text" id="child2-suffix" name="child2-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $cnSuffix2 ?>"/>
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child2-date-of-birth" name="child2-date-of-birth" value="<?php echo $cnDob2 ?>"/>
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(3)</label>
                  <div class="children-input-field">
                    <input type="text" id="child3-last-name" name="child3-last-name" placeholder="Last name" value="<?php echo $cnLastName3 ?>"/>
                    <input type="text" id="child3-first-name" name="child3-first-name" placeholder="First name" value="<?php echo $cnFirstName3 ?>"/>
                    <input type="text" id="child3-middle-name" name="child3-middle-name" placeholder="Middle name" value="<?php echo $cnMiddleName3 ?>"/>
                    <input type="text" id="child3-suffix" name="child3-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $cnSuffix3 ?>"/>
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child3-date-of-birth" name="child3-date-of-birth" value="<?php echo $cnDob3 ?>"/>
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(4)</label>
                  <div class="children-input-field">
                    <input type="text" id="child4-last-name" name="child4-last-name" placeholder="Last name" value="<?php echo $cnLastName4 ?>"/>
                    <input type="text" id="child4-first-name" name="child4-first-name" placeholder="First name" value="<?php echo $cnFirstName4 ?>"/>
                    <input type="text" id="child4-middle-name" name="child4-middle-name" placeholder="Middle name" value="<?php echo $cnMiddleName4 ?>"/>
                    <input type="text" id="child4-suffix" name="child4-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $cnSuffix4 ?>"/>
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child4-date-of-birth" name="child4-date-of-birth" value="<?php echo $cnDob4 ?>"/>
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(5)</label>
                  <div class="children-input-field">
                    <input type="text" id="child5-last-name" name="child5-last-name" placeholder="Last name" value="<?php echo $cnLastName5 ?>"/>
                    <input type="text" id="child5-first-name" name="child5-first-name" placeholder="First name" value="<?php echo $cnFirstName5 ?>"/>
                    <input type="text" id="child5-middle-name" name="child5-middle-name" placeholder="Middle name" value="<?php echo $cnMiddleName5 ?>"/>
                    <input type="text" id="child5-suffix" name="child5-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $cnSuffix5 ?>"/>
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child5-date-of-birth" name="child5-date-of-birth" value="<?php echo $cnDob5 ?>"/>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <h2>Other Beneficiary/ies</h2>
              <label>(if without spouse & child and parents are both deceased)</label>
            </div>
            <div class="other-beneficiary-fields">
              <div>
                <div class="other-beneficiary-field">
                  <label>(1)</label>
                  <div class="other-beneficiary-input-field">
  <input type="text" id="other-beneficiary1-last-name" name="other-beneficiary1-last-name" placeholder="Last name" value="<?php echo $obLastName1 ?>"/>
  <input type="text" id="other-beneficiary1-first-name" name="other-beneficiary1-first-name" placeholder="First name" value="<?php echo $obFirstName1 ?>"/>
  <input type="text" id="other-beneficiary1-middle-name" name="other-beneficiary1-middle-name" placeholder="Middle name" value="<?php echo $obMiddleName1 ?>"/>
  <input type="text" id="other-beneficiary1-suffix" name="other-beneficiary1-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $obSuffix1 ?>"/>
                  </div>
                </div>
                <div class="other-beneficiary-relationship-field">
                  <div class="other-beneficiary-input-field">
  <input type="text" id="other-beneficiary1-relationship" name="other-beneficiary1-relationship" placeholder="Relationship" value="<?php echo $obRelationship1 ?>"/>
                  </div>
                </div>
                <div class="other-beneficiary-dob-field">
                  <label>Date of birth</label>
                  <div class="other-beneficiary-input-field">
  <input type="date" id="other-beneficiary1-date-of-birth" name="other-beneficiary1-date-of-birth" value="<?php echo $obDob1 ?>"/>
                  </div>
                </div>
              </div>
              <div>
                <div class="other-beneficiary-field">
                  <label>(2)</label>
                  <div class="other-beneficiary-input-field">
                    <input type="text" id="other-beneficiary2-last-name" name="other-beneficiary2-last-name" placeholder="Last name" value="<?php echo $obLastName2 ?>"/>
                    <input type="text" id="other-beneficiary2-first-name" name="other-beneficiary2-first-name" placeholder="First name" value="<?php echo $obFirstName2 ?>"/>
                    <input type="text" id="other-beneficiary2-middle-name" name="other-beneficiary2-middle-name" placeholder="Middle name" value="<?php echo $obMiddleName2 ?>"/>
                    <input type="text" id="other-beneficiary2-suffix" name="other-beneficiary2-suffix" placeholder="Suffix e.g. 'Jr.'" value="<?php echo $obSuffix2 ?>"/>
                  </div>
                </div>
                <div class="other-beneficiary-relationship-field">
                  <div class="other-beneficiary-input-field">
                    <input type="text" id="other-beneficiary2-relationship" name="other-beneficiary2-relationship" placeholder="Relationship" value="<?php echo $obRelationship2 ?>"/>
                  </div>
                </div>
                <div class="other-beneficiary-dob-field">
                  <label>Date of birth</label>
                  <div class="other-beneficiary-input-field">
                    <input type="date" id="other-beneficiary2-date-of-birth" name="other-beneficiary2-date-of-birth" value="<?php echo $obDob2 ?>"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="for-self-employed">
          <div class="for-self-employed-header">
            <h1>FOR SELF-EMPLOYED/OVERSEAS FILIPINO WORKER/NON-WORKING SPOUSE</h1>
          </div>
          <div class="for-self-employed-content">
            <h2>Self-Employed (SE)</h2>
            <div class="for-self-employed-fields">
              <input type="text" id="profession" name="profession" placeholder="Profession/Business" value="<?php echo $seProfession ?>"/>
              <input type="text" id="year-started" name="year-started" placeholder="Year Prof./Business Started" value="<?php echo $seYearStarted ?>"/>
              <input type="text" id="monthly-earnings" name="monthly-earnings" placeholder="Monthly Earnings" value="<?php echo $seMonthlyEarnings ?>"/>
            </div>
            <h2>Overseas Filipino Worker(OFW)</h2>
            <div class="for-self-employed-fields">
            <textarea placeholder="Foreign Address" name="foreign-address" ><?php echo $ofwForeignAddress ?></textarea>
              <input type="text" id="ofw-monthly-earnings" name="ofw-monthly-earnings" placeholder="Monthly Earnings" value="<?php echo $ofwMonthlyEarnings ?>"/>
              <label>Are you applying for membership in the Flexi-Fund App?</label>
              <div class="for-self-employed-checkboxes">
                <input type="radio" id="flexi-fund-yes" name="flexi-fund" value="yes" <?php echo $isFlexiApproved ?>/>
                <label for="flexi-yes">Yes</label>
                <input type="radio" id="flexi-fund-no" name="flexi-fund" value="no" <?php echo $isFlexiDenied ?>/>
                <label for="flexi-no">No</label>
              </div>
            </div>
            <h2>Non-Working Spouse (NWS)</h2>
            <div class="non-working-spouse-fields">
              <input type="text" id="ss-ref-no" name="ss-ref-no" placeholder="SS No./Common Reference No. of Working Spouse" value="<?php echo $nwsSsRefNo ?>"/>
              <input type="text" id="monthly-income" name="monthly-income" placeholder="Monthly Income of Working Spouse (P)" value="<?php echo $nwsMonthlyIncome ?>"/>
              <div>
                <label>I agree with my spouse's membership with SSS.</label><br>
                <label for="working-spouse-signature">Upload an image of your signature over printed name:</label>
                <input type="file" id="working-spouse-signature" name="working-spouse-signature" />
              </div>
            </div>
          </div>
        </div>
        <div class="certification">
          <div class="certification-header">
            <h1>CERTIFICATION</h1>
          </div>
          <div class="certification-content">
            <h2>I certify that the information provided in this form are true and correct</h2>
            <div class="certification-fields">
              <label for="certification-signature">Upload an image of your signature over printed name:</label>
              <input type="file" id="certification-signature" name="certification-signature" />
              <label for="certification-date">Date</label>
              <input type="date" id="certification-date" name="certification-date" value="<?php echo $cCertificationDate ?>"/>
            </div>
            <h2>Registrant is required to affix fingerprints</h2>
            <div class="certification-fields">
              <label for="right-thumb">Right thumb</label>
              <input type="file" id="right-thumb" name="right-thumb" />
              <label for="right-index">Right index</label>
              <input type="file" id="right-index" name="right-index" />
            </div>
          </div>
        </div>
        <div class="ss-form">
          <div class="ss-form-header">
            <h3>PART II. TO BE FILLED OUT BY SSS</h3>
          </div>
          <div class="ss-form-content">
            <div>
              <h2>Business Code</h2>
              <label>(For SE)</label>
            </div>
            <div class="ss-form-fields">
  <input type="text" id="business-code" name="business-code" value="<?php echo $businessCode ?>"/>
            </div>
            <div>
              <h2>Monthly SS Contribution</h2>
              <label>(For SE/OFW/NWS)</label>
            </div>
            <div class="ss-form-fields">
  <input type="text" id="ss-contribution" name="ss-contribution" value="<?php echo $ssContribution ?>"/>
            </div>
            <div>
              <h2>Start of Payment</h2>
              <label>(For SE/NWS)</label>
            </div>
            <div class="ss-form-fields">
  <input type="text" id="start-of-payment" name="start-of-payment" value="<?php echo $startOfPayment ?>"/>
            </div>
            <div>
              <h2>Working Spouse's MSC</h2>
              <label>(For NWS)</label>
            </div>
            <div class="ss-form-fields">
  <input type="text" id="working-spouse-msc" name="working-spouse-msc" value="<?php echo $workingSpouseMsc ?>"/>
            </div>
            <div>
              <h2>Approved MSC</h2>
              <label>(For SE/OFW/NWS)</label>
            </div>
            <div class="ss-form-fields">
  <input type="text" id="approved-msc" name="approved-msc" value="<?php echo $approvedMsc ?>"/>
            </div>
            <div>
              <h2>Flexi-Fund Application</h2>
              <label>(For OFW)</label>
            </div>
            <div class="ss-form-radio">
              <div>
                  <input type="radio" id="flexi-fund-approved" name="flexi-fund-application" value="approved" <?php echo $isApproved ?>/>
                  <label for="flexi-fund-application">Approved</label>
              </div>
              <div>
                  <input type="radio" id="flexi-fund-disapproved" name="flexi-fund-application" value="denied" <?php echo $isDenied ?>/>
                  <label for="flexi-fund-application">Denied</label>
              </div>
            </div>
            <div>
              <h2>Received by</h2>
              <label>(Representative Office/Partner/Agent)</label>
            </div>
            <div class="ss-form-fields">
              <label for="received-by">Upload signature over printed name:</label>
              <input type="file" id="received-by" name="received-by" />
              <label for="receive-datetime">Date & Time</label>
  <input type="datetime-local" id="receive-datetime" name="receive-datetime" value="<?php echo $receiveDateTime ?>"/>
            </div>
            <div>
              <h2>Received & processed by</h2>
              <label>(MSS, Branch/Service Office/Foreign Office)</label>
            </div>
            <div class="ss-form-fields">
              <label for="received-processed-by">Upload signature over printed name:</label>
              <input type="file" id="received-processed-by" name="received-processed-by" />
              <label for="process-datetime">Date & Time</label>
              <input type="datetime-local" id="process-datetime" name="process-datetime" value="<?php echo $processDateTime ?>"/>
            </div>
            <div>
              <h2>Reviewed by</h2>
              <label>(MSS, Branch/Service Office)</label>
            </div>
            <div class="ss-form-fields">
              <label for="reviewed-by">Upload signature over printed name:</label>
              <input type="file" id="reviewed-by" name="reviewed-by" />
              <label for="review-datetime">Date & Time</label>
              <input type="datetime-local" id="review-datetime" name="review-datetime" value="<?php echo $reviewDateTime ?>"/>
            </div>
          </div>
        </div>
        <div class="submit-field">
           <input type="submit" id="submit-button" class="submit-button" />
        </div>
      </form>
    </div>
  </main>
<script src="script.js"></script>
</body>
</html>
