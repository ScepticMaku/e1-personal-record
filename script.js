const homeAddressTitle = document.getElementById("home-address-title");
const homeAddressFields = document.getElementById("home-address-fields");
const sameWithHome = document.getElementById("same-with-home");
const submitButton = document.getElementById("submit-button");

/*
const lastNameField = document.getElementById("last-name");
const firstNameField = document.getElementById("first-name");
const dobField = document.getElementById("date-of-birth");
const maleRadio = document.getElementById("male");
const femaleRadio = document.getElementById("female");
const singleRadio = document.getElementById("single");
const marriedRadio = document.getElementById("married");
const widowedRadio = document.getElementById("widowed");
const legallySeparatedRadio = document.getElementById("legally-separated");
const othersRadio = document.getElementById("others");
const othersField = document.getElementById("others-field");
const nationalityField = document.getElementById("nationality");
const pobCityField = document.getElementById("pob-city");
const pobProvinceField = document.getElementById("pob-province");
const pobCountryField = document.getElementById("pob-country");
const haCityField = document.getElementById("ha-city");
const haProvinceField = document.getElementById("ha-province");
const haCountryField = document.getElementById("ha-country");
const phoneNumberField = document.getElementById("phone-number");
const emailAddressField = document.getElementById("email-address");
*/

sameWithHome.addEventListener("click", function () {
  let isChecked = sameWithHome.checked;

  if (isChecked) {
    homeAddressTitle.classList.add("hidden");
    homeAddressFields.classList.add("hidden");
  } else {
    homeAddressTitle.classList.remove("hidden");
    homeAddressFields.classList.remove("hidden");
  }
});

/*
function validateForm() {
  if (isEmpty(lastNameField.value)) {
    alert("Last name field must not be empty.");
    return false;
  }

  if (isEmpty(firstNameField.value)) {
    alert("First name field must not be empty.");
    return false;
  }

  if (isEmpty(dobField.value)) {
    alert("You must set your date of birth.");
    return false;
  }

  if (!validateBirthDate(dobField.value)) {
    alert("You must be 18 years old and above to do this form.");
    return false;
  }

  if (!(maleRadio.checked || femaleRadio.checked)) {
    alert("You must set your sex.");
    return false;
  }

  if (
    !(
      singleRadio.checked ||
      marriedRadio.checked ||
      widowedRadio.checked ||
      legallySeparatedRadio.checked ||
      othersRadio.checked
    )
  ) {
    alert("You must set your civil status.");
    return false;
  }

  if (othersRadio.checked && isEmpty(othersField.value)) {
    alert("You must specify a civil status.");
    return false;
  }

  if (isEmpty(nationalityField.value)) {
    alert("Nationality field must not be empty.");
    return false;
  }

  if (isEmpty(pobCityField.value)) {
    alert("You must enter a city in your place of birth.");
    return false;
  }

  if (isEmpty(pobProvinceField.value) && isEmpty(pobCountryField.value)) {
    alert(
      "You must choose to enter between province or country in your place of birth.",
    );
    return false;
  }

  if (!isEmpty(pobProvinceField.value) && !isEmpty(pobCountryField.value)) {
    alert(
      "You must choose to enter between province or country in your place of birth.",
    );
    return false;
  }

  if (!sameWithHome.checked) {
    if (isEmpty(haCityField.value)) {
      alert("You must enter a city in your home address.");
      return false;
    }

    if (isEmpty(haProvinceField.value) && isEmpty(haCountryField.value)) {
      alert(
        "You must choose to enter between province or country in your home address.",
      );
      return false;
    }

    if (!isEmpty(haProvinceField.value) && !isEmpty(haCountryField.value)) {
      alert(
        "You must choose to enter between province or country in your home address.",
      );
      return false;
    }
  }

  if (isEmpty(phoneNumberField.value)) {
    alert("You must enter a phone number.");
    return false;
  }

  if (isEmpty(emailAddressField.value)) {
    alert("You must enter an email address");
    return false;
  }

  if (!validateEmail(emailAddressField.value)) {
    alert("Email format is incorrect.");
    return false;
  }
}

const isEmpty = (data) => {
  // Check if data is a number or boolean, and return false as they're never considered empty
  if (typeof data === "number" || typeof data === "boolean") {
    return false;
  }

  // Check if data is undefined or null, and return true as they're considered empty
  if (typeof data === "undefined" || data === null) {
    return true;
  }

  // Check if data has a length property (e.g. strings, arrays) and return true if the length is 0
  if (typeof data.length !== "undefined") {
    return data.length === 0;
  }

  // Check if data is an object and use Object.keys() to determine if it has any enumerable properties
  if (typeof data === "object") {
    return Object.keys(data).length === 0;
  }

  // Return false for any other data types, as they're not considered empty
  return false;
};

function validateBirthDate(inputDate) {
  const currentDate = new Date();
  const userDate = new Date(inputDate);

  // Check if userDate is a valid date and is not in the future
  if (isNaN(userDate) || userDate > currentDate) {
    return false;
  }
  // Perform additional validation if necessary, such as minimum age requirement
  // Example: Ensure the user is at least 18 years old
  const minAgeDate = new Date();
  minAgeDate.setFullYear(minAgeDate.getFullYear() - 18);
  if (userDate > minAgeDate) {
    return false;
  }
  return true;
}

function validateEmail(email) {
  const input = document.createElement("input");
  input.type = "email";
  input.value = email;
  return input.checkValidity();
}
*/
