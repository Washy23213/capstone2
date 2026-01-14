console.log("registration.js loaded");

document.addEventListener("DOMContentLoaded", function () {

  // ==================== MULTI-STEP FORM ====================
  const fieldsets = document.querySelectorAll("fieldset");
  let currentStep = 0;

  function showStep(step) {
    fieldsets.forEach((fs, index) => {
      fs.classList.toggle("active", index === step);
    });
  }

  showStep(currentStep);

  function validateStep(step) {
    const currentFieldset = fieldsets[step];
    const inputs = currentFieldset.querySelectorAll("input, select, textarea");

    for (let input of inputs) {
      if (input.disabled) continue;
      if (!input.hasAttribute("required")) continue;

      if (input.type === "radio") {
        const checked = currentFieldset.querySelector(
          `input[name="${input.name}"]:checked`
        );
        if (!checked) {
          alert("Please complete all required fields.");
          return false;
        }
      } else if (!input.value || !input.value.trim()) {
        alert("Please fill out all required fields.");
        input.focus();
        return false;
      }
    }

    return true;
  }

  // ==================== HISTORY STATE FOR FORM STEPS ====================
  function pushStepToHistory(step) {
    window.history.pushState({ step: step }, null, "");
  }

  // Initialize history state
  window.history.replaceState({ step: currentStep }, null, "");

  // Listen to browser back/forward buttons
  window.addEventListener("popstate", function(event) {
    if (event.state && typeof event.state.step !== "undefined") {
      currentStep = event.state.step;
      showStep(currentStep);
      window.scrollTo(0, 0);
    } else {
      // Stay on first step if no state
      currentStep = 0;
      showStep(currentStep);
      window.history.replaceState({ step: currentStep }, null, "");
    }
  });

  // ==================== NEXT / PREVIOUS BUTTONS ====================
  document.querySelectorAll(".next-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (!validateStep(currentStep)) return;
      if (currentStep < fieldsets.length - 1) {
        currentStep++;
        showStep(currentStep);
        window.scrollTo(0, 0);
        pushStepToHistory(currentStep); // push only on Next
      }
    });
  });

  document.querySelectorAll(".previous-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
        window.scrollTo(0, 0);
        // Do NOT push history here! Let browser handle back/forward
      }
    });
  });

  // ==================== HELPER FUNCTIONS ====================
  function populateDropdown(selectId, options, placeholder = "Select") {
    const select = document.getElementById(selectId);
    if (!select) return;
    select.innerHTML = "";
    select.add(new Option(placeholder, ""));
    options.forEach(opt => select.add(new Option(opt, opt)));
  }

  function populateYearDropdown(selectElementId, startYear = 1914) {
    const yearSelect = document.getElementById(selectElementId);
    if (!yearSelect) return;
    const currentYear = new Date().getFullYear();
    yearSelect.innerHTML = "";
    yearSelect.add(new Option("Select Year", ""));
    for (let year = currentYear; year >= startYear; year--) {
      yearSelect.add(new Option(year, year));
    }
  }

  // ==================== DROPDOWN POPULATION ====================
  populateDropdown("department", [
    "College of Agriculture","College of Arts and Sciences","College of Education",
    "College of Veterinary Medicine","College of Engineering","College of Forestry and Environmental Science",
    "College of Business and Management","College of Human Ecology","College of Nursing",
    "College of Information Sciences and Computing"
  ], "Select Department");

  populateDropdown("regionOfOrigin", [
    "NCR – National Capital Region","CAR – Cordillera Administrative Region","Region I – Ilocos Region",
    "Region II – Cagayan Valley","Region III – Central Luzon","Region IV-A – CALABARZON",
    "Region IV-B – MIMAROPA","Region V – Bicol Region","Region VI – Western Visayas",
    "Region VII – Central Visayas","Region VIII – Eastern Visayas","Region IX – Zamboanga Peninsula",
    "Region X – Northern Mindanao","Region XI – Davao Region","Region XII – SOCCSKSARGEN",
    "Region XIII – Caraga","BARMM – Bangsamoro Autonomous Region in Muslim Mindanao","N/A"
  ], "Select Region");

  populateDropdown("country", ["Philippines", "Other"]);
  populateDropdown("highschool", [
    "CMULHS - Junior Highschool Graduated","CMULHS - Senior Highschool Graduated",
    "CMU Laboratory High School","CMU - Senior High School","N/A"
  ]);
  populateDropdown("degree", [
    "Bachelor of Science in Agriculture","Bachelor of Science in Development Communication",
    "Bachelor of Arts in English","Bachelor of Arts in History","Bachelor of Arts in Political Science",
    "Bachelor of Arts in Psychology","Bachelor of Arts in Sociology","Bachelor of Science in Biology",
    "Bachelor of Science in Chemistry","Bachelor of Science in Mathematics","Bachelor of Science in Forestry",
    "Bachelor of Science in Environmental Science","Bachelor of Science in Business Administration",
    "Bachelor of Science in Accountancy","Bachelor of Science in Accounting Technology",
    "Bachelor of Science in Office Administration","Bachelor of Science in Education",
    "Bachelor of Science in Home Economics Education","Bachelor of Science in Food Technology",
    "Bachelor of Science in Hotel and Restaurant Management","Bachelor of Science in Nutrition and Dietetics",
    "Bachelor of Science in Nursing"
  ]);

  populateDropdown("major", [
    "Major in Agronomy","Major in Agricultural Economics","Major in Agricultural Education",
    "Major in Agricultural Extension","Major in Animal Science","Major in Entomology",
    "Major in Horticulture","Major in Plant Pathology","Major in Soil Science","Major in Marketing Management",
    "Major in Operations Management","Major in Financial Management","Major in Biology","Major in English",
    "Major in Filipino","Major in General Science","Major in Mathematics","Major in Physical Education",
    "Major in History","Major in Political Science","Major in Psychology","Major in Sociology",
    "Major in Software Development","Major in Information Management","Major in Data Networking","N/A"
  ]);

  populateDropdown("nondegree", [
    "Short Course in Agriculture","Short Course in Business Administration","Short Course in Education",
    "Vocational Training","Certificate Program","Other","N/A"
  ]);

  populateDropdown("honorORaward", [
    "Cum Laude","Magna Cum Laude","Summa Cum Laude","Dean's Lister",
    "Valedictorian","Salutatorian","Other","N/A"
  ]);

  populateDropdown("proExam", [
    "Board Exam - Nursing","Board Exam - Accountancy","Board Exam - Engineering",
    "Board Exam - Education","Board Exam - IT","None","Other"
  ]);

  populateDropdown("proExamreason", [
    "Licensure Requirement","Career Advancement","Personal Interest","Other"
  ]);

  populateDropdown("trainingcount", ["0","1","2","3","4","5+"]);

  populateYearDropdown("yearGraduated");
  populateYearDropdown("mastyearGraduated");
  populateYearDropdown("doctyearGraduated");
  populateYearDropdown("nondegreeyearGraduated");
  populateYearDropdown("yearGraduatedHS");
  populateYearDropdown("proExamyear");  


  // ==================== MASTER DEGREE → MAJOR MAP ====================
  const masterDegreeToMajors = {
    "Master of Science in Agriculture":["Agronomy","Agricultural Economics","Animal Science","Horticulture","Soil Science","Plant Pathology"],
    "Master of Science in Biology":["Biology"],
    "Master of Science in Chemistry":["Chemistry"],
    "Master of Science in Mathematics":["Mathematics"],
    "Master of Arts in Education":["Educational Management","Curriculum and Instruction","Guidance and Counseling"],
    "Master of Arts in English":["English Language","Literature"],
    "Master of Arts in Filipino":["Filipino Language","Panitikan"],
    "Master of Arts in History":["History"],
    "Master of Arts in Political Science":["Political Science"],
    "Master of Business Administration":["Marketing Management","Operations Management","Financial Management"],
    "Master of Public Administration":["Public Administration"],
    "Master of Science in Information Technology":["Information Technology","Software Engineering","Data Analytics"],
    "N/A":["N/A"]
  };

  const masterSelect = document.getElementById("master");
  const mastMajorSelect = document.getElementById("mastmajor");

  if (masterSelect && mastMajorSelect) {
    Object.keys(masterDegreeToMajors).forEach(degree => {
      masterSelect.add(new Option(degree, degree));
    });
    mastMajorSelect.disabled = true;

    masterSelect.addEventListener("change", function () {
      const selectedDegree = this.value;
      mastMajorSelect.options.length = 0;
      if (!selectedDegree || selectedDegree === "N/A") {
        mastMajorSelect.add(new Option("N/A", "N/A"));
        mastMajorSelect.disabled = false;
        return;
      }
      mastMajorSelect.add(new Option("Select Major", ""));
      masterDegreeToMajors[selectedDegree].forEach(major => {
        mastMajorSelect.add(new Option(major, major));
      });
      mastMajorSelect.disabled = false;
    });
  }

  // ==================== DOCTORATE DEGREE → MAJOR MAP ====================
  const doctorateDegreeToMajors = {
    "Doctor of Philosophy (PhD)":["Agriculture","Biology","Chemistry","Education","Business Administration","Information Technology"],
    "Doctor of Education (EdD)":["Educational Management","Curriculum and Instruction"],
    "Doctor of Public Administration (DPA)":["Public Administration"],
    "Doctor of Business Administration (DBA)":["Business Administration"],
    "Doctor of Veterinary Medicine":["Veterinary Medicine"],
    "N/A":["N/A"]
  };

  const doctorateSelect = document.getElementById("doctorate");
  const doctMajorSelect = document.getElementById("doctmajor");

  if (doctorateSelect && doctMajorSelect) {
    Object.keys(doctorateDegreeToMajors).forEach(degree => {
      doctorateSelect.add(new Option(degree, degree));
    });
    doctMajorSelect.disabled = true;

    doctorateSelect.addEventListener("change", function () {
      const selectedDegree = this.value;
      doctMajorSelect.options.length = 0;
      if (!selectedDegree || selectedDegree === "N/A") {
        doctMajorSelect.add(new Option("N/A", "N/A"));
        doctMajorSelect.disabled = false;
        return;
      }
      doctMajorSelect.add(new Option("Select Major", ""));
      doctorateDegreeToMajors[selectedDegree].forEach(major => {
        doctMajorSelect.add(new Option(major, major));
      });
      doctMajorSelect.disabled = false;
    });
  }

  // ==================== FORM SUBMISSION ====================
  const form = document.getElementById("multiStepForm");
  if (form) {
    form.addEventListener("submit", function(e) {
      for (let i = 0; i < fieldsets.length; i++) {
        if (!validateStep(i)) {
          e.preventDefault();
          showStep(i);
          const firstInvalid = fieldsets[i].querySelector("input:invalid, select:invalid, textarea:invalid");
          if (firstInvalid) firstInvalid.focus();
          return;
        }
      }
      console.log("Form is valid and will submit to the server!");
    });
  }

});
