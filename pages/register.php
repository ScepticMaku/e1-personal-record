<?php

session_start();
// Declare the error messages in session as variables here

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
  <title>Register</title>
  <link rel="stylesheet" href="../style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
</head>
<body>
  <main>
    <a href="../index.php">Home</a>
      <!--
      <div class="success-message-container">
        <?php
          if($successMessage) {
            ?>
          <h1 style="color: #3ef600;"><?php echo $successMessage ?></h1>
          <?php
          }
        ?>
      </div>
      -->
    <div class="form">
      <form action="../controllers/add-record.php"  method="post" enctype="multipart/form-data"> 
        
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
                <input type="text" id="ss-number" name="ss-number" />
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
                    <input type="text" id="last-name" name="last-name" placeholder="Last name" />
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
                  <input type="text" id="first-name" name="first-name" placeholder="First name" />
                </div>
                <input type="text" id="middle-name" name="middle-name" placeholder="Middle name" />
                <input type="text" id="suffix" name="suffix" placeholder="Suffix e.g. 'Jr.'" />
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
                  <input type="date" id="date-of-birth" name="date-of-birth" />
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
                      <input type="radio" id="male" name="sex" value="Male" />
                      <label for="gender">Male</label>
                    </div>
                    <div>
                      <input type="radio" id="female" name="sex" value="Female" />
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
                    <div> <input type="radio" id="single" name="civil-status-radio" value="Single" />
                      <label for="single">Single</label>
                    </div>
                    <div>
                      <input type="radio" id="married" name="civil-status-radio" value="Married" />
                      <label for="married">Married</label>
                    </div>
                    <div>
                      <input type="radio" id="widowed" name="civil-status-radio" value="Widowed" />
                      <label for="widowed">Widowed</label>
                    </div>
                    <div>
                      <input type="radio" id="legally-separated" name="civil-status-radio" value="Legally Separated" />
                      <label for="legally-separated">Legally Separated</label>
                    </div>
                    <div>
                      <input type="radio" id="others" name="civil-status-radio" value="Others" />
                      <label for="others">Others</label>
                    </div>
                    <input type="text" id="civil-status-field" name="civil-status-field" />
                  </div>
                </div>
              <div>
                <h2>Tax Identification Number</h2>
                <p>(if any)</p>
              </div>
              <div class="personal-data-left-field">
                <input type="text" id="tax-id-number" name="tax-id-number" />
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
                  <input type="text" id="nationality" name="nationality" />
                </div>
              </div>
              <h2>Religion</h2>
              <div class="personal-data-left-field">
                <input type="text" id="religion" name="religion" />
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
                    <input type="text" id="pob-city" name="pob-city" placeholder="City/Municipality e.g., City of Talisay" />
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
                    <input type="text" id="pob-province" name="pob-province" placeholder="Province" />
                </div>
                <label>(if born outside Philippines enter country instead of province)</label>
                <input type="text" id="pob-country" name="pob-country" placeholder="Country" />
              </div>
            </div>
              <div class="personal-data-right">
              <div id="home-address-title">
                  <h2>Home Address</h2>
              </div>
              <div class="personal-data-left-fields" id="home-address-fields">
                <input type="text" id="ha-unitno-and-bldg-name" name="ha-unitno-and-bldg-name" placeholder="RM./FLR./UNIT NO. & BLDG. NAME" />
                <input type="text" id="ha-houselot-and-blkno" name="ha-houselot-and-blkno" placeholder="HOUSE/LOT & BLK. NO." />
                <input type="text" id="ha-street-name" name="ha-street-name" placeholder="Street Name" />
                <input type="text" id="ha-subdivision" name="ha-subdivision" placeholder="Subdivision" />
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
                    <input type="text" id="ha-barangay" name="ha-barangay" placeholder="Barangay/District/Locality" />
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
                    <input type="text" id="ha-city" name="ha-city" placeholder="City/Municipality e.g., City of Talisay" />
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
                    <input type="text" id="ha-province" name="ha-province" placeholder="Province" />
                </div>
                <label>(if born outside Philippines enter country instead of province)</label>
                <input type="text" id="ha-country" name="ha-country" placeholder="Country" />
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
                    <input type="text" id="phone-number" name="phone-number" />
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
                    <input type="text" id="email-address" name="email-address" />
                </div>
              </div>
              <h2>Telephone Number</h2>
              <div class="personal-data-left-field">
                <input type="text" id="telephone-number" name="telephone-number" placeholder="Country Code + Area Code + Tel No." />
              </div>
              <h2>Father's Name</h2>
              <div class="personal-data-left-fields">
                <input type="text" id="father-last-name" name="father-last-name" placeholder="Last name" />
                <input type="text" id="father-first-name" name="father-first-name" placeholder="First name" />
                <input type="text" id="father-middle-name" name="father-middle-name" placeholder="Middle name" />
                <input type="text" id="father-suffix" name="father-suffix" placeholder="Suffix e.g. 'Jr.'" />
              </div>
              <h2>Mother's Maiden Name</h2>
              <div class="personal-data-left-fields">
                <input type="text" id="maiden-last-name" name="maiden-last-name" placeholder="Last name" />
                <input type="text" id="maiden-first-name" name="maiden-first-name" placeholder="First name" />
                <input type="text" id="maiden-middle-name" name="maiden-middle-name" placeholder="Middle name" />
                <input type="text" id="maiden-suffix" name="maiden-suffix" placeholder="Suffix e.g. 'Jr.'" />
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
              <input type="text" id="spouse-last-name" name="spouse-last-name" placeholder="Last name" />
              <input type="text" id="spouse-first-name" name="spouse-first-name" placeholder="First name" />
              <input type="text" id="spouse-middle-name" name="spouse-middle-name" placeholder="Middle name" />
              <input type="text" id="spouse-suffix" name="spouse-suffix" placeholder="Suffix e.g. 'Jr.'" />
            </div>
            <h2>Date of birth</h2>
            <div class="personal-data-left-field">
              <input type="date" id="spouse-date-of-birth" name="spouse-date-of-birth" />
            </div>
            <div>
              <h2>Child/ren</h2>
            </div>
            <div class="children-fields">
              <div>
                <div class="children-field">
                  <label>(1)</label>
                  <div class="children-input-field">
                    <input type="text" id="child1-last-name" name="child1-last-name" placeholder="Last name" />
                    <input type="text" id="child1-first-name" name="child1-first-name" placeholder="First name" />
                    <input type="text" id="child1-middle-name" name="child1-middle-name" placeholder="Middle name" />
                    <input type="text" id="child1-suffix" name="child1-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child1-date-of-birth" name="child1-date-of-birth" />
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(2)</label>
                  <div class="children-input-field">
                    <input type="text" id="child2-last-name" name="child2-last-name" placeholder="Last name" />
                    <input type="text" id="child2-first-name" name="child2-first-name" placeholder="First name" />
                    <input type="text" id="child2-middle-name" name="child2-middle-name" placeholder="Middle name" />
                    <input type="text" id="child2-suffix" name="child2-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child2-date-of-birth" name="child2-date-of-birth" />
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(3)</label>
                  <div class="children-input-field">
                    <input type="text" id="child3-last-name" name="child3-last-name" placeholder="Last name" />
                    <input type="text" id="child3-first-name" name="child3-first-name" placeholder="First name" />
                    <input type="text" id="child3-middle-name" name="child3-middle-name" placeholder="Middle name" />
                    <input type="text" id="child3-suffix" name="child3-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child3-date-of-birth" name="child3-date-of-birth" />
                  </div>
                </div>
     </div>
              <div>
                <div class="children-field">
                  <label>(4)</label>
                  <div class="children-input-field">
                    <input type="text" id="child4-last-name" name="child4-last-name" placeholder="Last name" />
                    <input type="text" id="child4-first-name" name="child4-first-name" placeholder="First name" />
                    <input type="text" id="child4-middle-name" name="child4-middle-name" placeholder="Middle name" />
                    <input type="text" id="child4-suffix" name="child4-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child4-date-of-birth" name="child4-date-of-birth" />
                  </div>
                </div>
              </div>
              <div>
                <div class="children-field">
                  <label>(5)</label>
                  <div class="children-input-field">
                    <input type="text" id="child5-last-name" name="child5-last-name" placeholder="Last name" />
                    <input type="text" id="child5-first-name" name="child5-first-name" placeholder="First name" />
                    <input type="text" id="child5-middle-name" name="child5-middle-name" placeholder="Middle name" />
                    <input type="text" id="child5-suffix" name="child5-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="children-dob-field">
                  <label>Date of birth</label>
                  <div class="children-input-field">
                    <input type="date" id="child5-date-of-birth" name="child5-date-of-birth" />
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
                    <input type="text" id="other-beneficiary1-last-name" name="other-beneficiary1-last-name" placeholder="Last name" />
                    <input type="text" id="other-beneficiary1-first-name" name="other-beneficiary1-first-name" placeholder="First name" />
                    <input type="text" id="other-beneficiary1-middle-name" name="other-beneficiary1-middle-name" placeholder="Middle name" />
                    <input type="text" id="other-beneficiary1-suffix" name="other-beneficiary1-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="other-beneficiary-relationship-field">
                  <div class="other-beneficiary-input-field">
                    <input type="text" id="other-beneficiary1-relationship" name="other-beneficiary1-relationship" placeholder="Relationship" />
                  </div>
                </div>
                <div class="other-beneficiary-dob-field">
                  <label>Date of birth</label>
                  <div class="other-beneficiary-input-field">
                    <input type="date" id="other-beneficiary1-date-of-birth" name="other-beneficiary1-date-of-birth" />
                  </div>
                </div>
              </div>
              <div>
                <div class="other-beneficiary-field">
                  <label>(2)</label>
                  <div class="other-beneficiary-input-field">
                    <input type="text" id="other-beneficiary2-last-name" name="other-beneficiary2-last-name" placeholder="Last name" />
                    <input type="text" id="other-beneficiary2-first-name" name="other-beneficiary2-first-name" placeholder="First name" />
                    <input type="text" id="other-beneficiary2-middle-name" name="other-beneficiary2-middle-name" placeholder="Middle name" />
                    <input type="text" id="other-beneficiary2-suffix" name="other-beneficiary2-suffix" placeholder="Suffix e.g. 'Jr.'" />
                  </div>
                </div>
                <div class="other-beneficiary-relationship-field">
                  <div class="other-beneficiary-input-field">
                    <input type="text" id="other-beneficiary2-relationship" name="other-beneficiary2-relationship" placeholder="Relationship" />
                  </div>
                </div>
                <div class="other-beneficiary-dob-field">
                  <label>Date of birth</label>
                  <div class="other-beneficiary-input-field">
                    <input type="date" id="other-beneficiary2-date-of-birth" name="other-beneficiary2-date-of-birth" />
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
              <input type="text" id="profession" name="profession" placeholder="Profession/Business" />
              <input type="text" id="year-started" name="year-started" placeholder="Year Prof./Business Started" />
              <input type="text" id="monthly-earnings" name="monthly-earnings" placeholder="Monthly Earnings" />
            </div>
            <h2>Overseas Filipino Worker(OFW)</h2>
            <div class="for-self-employed-fields">
              <textarea placeholder="Foreign Address" name="foreign-address"></textarea>
              <input type="text" id="ofw-monthly-earnings" name="ofw-monthly-earnings" placeholder="Monthly Earnings" />
              <label>Are you applying for membership in the Flexi-Fund App?</label>
              <div class="for-self-employed-checkboxes">
                <input type="radio" id="flexi-fund-yes" name="flexi-fund" value="yes" />
                <label for="flexi-yes">Yes</label>
                <input type="radio" id="flexi-fund-no" name="flexi-fund" value="no" />
                <label for="flexi-no">No</label>
              </div>
            </div>
            <h2>Non-Working Spouse (NWS)</h2>
            <div class="non-working-spouse-fields">
              <input type="text" id="ss-ref-no" name="ss-ref-no" placeholder="SS No./Common Reference No. of Working Spouse" />
              <input type="text" id="monthly-income" name="monthly-income" placeholder="Monthly Income of Working Spouse (P)" />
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
              <input type="date" id="certification-date" name="certification-date" />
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
              <input type="text" id="business-code" name="business-code" />
            </div>
            <div>
              <h2>Monthly SS Contribution</h2>
              <label>(For SE/OFW/NWS)</label>
            </div>
            <div class="ss-form-fields">
              <input type="text" id="ss-contribution" name="ss-contribution" />
            </div>
            <div>
              <h2>Start of Payment</h2>
              <label>(For SE/NWS)</label>
            </div>
            <div class="ss-form-fields">
              <input type="text" id="start-of-payment" name="start-of-payment" />
            </div>
            <div>
              <h2>Working Spouse's MSC</h2>
              <label>(For NWS)</label>
            </div>
            <div class="ss-form-fields">
              <input type="text" id="working-spouse-msc" name="working-spouse-msc" />
            </div>
            <div>
              <h2>Approved MSC</h2>
              <label>(For SE/OFW/NWS)</label>
            </div>
            <div class="ss-form-fields">
              <input type="text" id="approved-msc" name="approved-msc" />
            </div>
            <div>
              <h2>Flexi-Fund Application</h2>
              <label>(For OFW)</label>
            </div>
            <div class="ss-form-radio">
              <div>
                  <input type="radio" id="flexi-fund-approved" name="flexi-fund-application" value="approved" />
                  <label for="flexi-fund-application">Approved</label>
              </div>
              <div>
                  <input type="radio" id="flexi-fund-disapproved" name="flexi-fund-application" value="denied" />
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
              <input type="datetime-local" id="receive-datetime" name="receive-datetime" />
            </div>
            <div>
              <h2>Received & processed by</h2>
              <label>(MSS, Branch/Service Office/Foreign Office)</label>
            </div>
            <div class="ss-form-fields">
              <label for="received-processed-by">Upload signature over printed name:</label>
              <input type="file" id="received-processed-by" name="received-processed-by" />
              <label for="process-datetime">Date & Time</label>
              <input type="datetime-local" id="process-datetime" name="process-datetime" />
            </div>
            <div>
              <h2>Reviewed by</h2>
              <label>(MSS, Branch/Service Office)</label>
            </div>
            <div class="ss-form-fields">
              <label for="reviewed-by">Upload signature over printed name:</label>
              <input type="file" id="reviewed-by" name="reviewed-by" />
              <label for="review-datetime">Date & Time</label>
              <input type="datetime-local" id="review-datetime" name="review-datetime" />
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
