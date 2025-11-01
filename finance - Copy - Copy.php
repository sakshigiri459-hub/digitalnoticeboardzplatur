<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Finance Department / अर्थ विभाग</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fbc2eb, #a6c1ee);
      padding: 20px;
      color: #003566;
    }
    .header {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
      gap: 10px;
    }
    .header img {
      height: 60px;
    }
    .header h2[data-lang] {
      margin: 0;
      font-size: 1.8rem;
    }
    h1 {
      text-align: center;
      color: red;
      text-decoration: underline;
    }
    p {
      text-align: center;
      max-width: 800px;
      margin: auto;
      font-size: 1.1rem;
    }
    .photos {
      text-align: center;
      margin-top: 30px;
    }
    .photos img {
      width: 250px;
      margin: 10px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
      transition: transform 0.5s ease-in-out;
    }
    .photos img:hover {
      transform: scale(1.1);
    }
    .notices {
      background: #fff3cd;
      padding: 20px;
      margin-top: 40px;
      border-radius: 12px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .notices h3 {
      color: #b22222;
    }
    ul {
      padding-left: 20px;
    }
    li {
      margin-bottom: 8px;
    }
    .ceo-section {
      text-align: center;
      margin-top: 40px;
    }
    .ceo-photo {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    }
    .language-selector {
      position: absolute;
      top: 20px;
      right: 20px;
      z-index: 100;
    }
    .language-selector select {
      padding: 6px 10px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
    }
    .top-bar {
      background-color: #003566;
      padding: 10px 20px;
      text-align: center;
      color: white;
      font-size: 1.2rem;
      font-weight: bold;
    }
    nav {
      background-color: #003566;
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 10px;
      margin-bottom: 30px;
      flex-wrap: wrap;
      position: relative;
    }
    nav a[data-lang] {
      color: white;
      text-decoration: none;
      font-weight: bold;
      background-color: #00509d;
      padding: 8px 16px;
      border-radius: 8px;
      transition: background-color 0.3s;
    }
    nav a:hover {
      background-color: #0077cc;
    }
    .dropdown {
      position: relative;
    }
    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #00509d;
      min-width: 250px;
      z-index: 1;
      border-radius: 8px;
      top: 100%;
    }
    .dropdown:hover .dropdown-content {
      display: block;
    }
    .dropdown-content a {
      display: block;
      color: white;
      padding: 10px;
      text-decoration: none;
      font-weight: normal;
    }
    .dropdown-content a:hover {
      background-color: #0077cc;
    }
  </style>
  <script>
    const languageData = {
      mr: {
        heading: "अर्थ विभाग",
        topBar: "आपण सध्या अर्थ विभाग पाहत आहात",
        content: `अर्थ विभाग हा जिल्हा परिषदेच्या आर्थिक नियोजन, खर्च व्यवस्थापन आणि बजेटची अंमलबजावणी यांसाठी जबाबदार आहे. वित्तीय अहवाल, निधी वितरण, आणि शासकीय लेखांकन कार्य या विभागाच्या मुख्य जबाबदाऱ्या आहेत.`,
        ceo: "श्री.ए.बी.चाटे - आर्थिक अधिकारी, जिल्हा परिषद लातूर",
        noticeTitle: "सूचना",
        notices: [
          "21 जुलै रोजी वार्षिक अर्थ सर्वेक्षण बैठक होणार आहे.",
          "28 जुलैपासून नवीन बजेट प्रशिक्षण कार्यशाळा सुरू होईल."
        ]
      },
      en: {
        heading: "Finance Department",
        topBar: "You are currently viewing the Finance Department",
        content: `The Finance Department manages financial planning, expenditure, and budget execution for the Zilla Parishad. It handles financial reports, fund distribution, and official accounting procedures.`,
        ceo: "Mr. Sanjay Patil - Finance Officer, Zilla Parishad Latur",
        noticeTitle: "Notices",
        notices: [
          "Annual finance review meeting will be held on July 21.",
          "Budget training workshop starts from July 28."
        ]
      }
    };

    function updateLanguage(lang) {
      const data = languageData[lang];
      document.querySelector("h1").textContent = data.heading;
      document.querySelector(".top-bar").textContent = data.topBar;
      document.querySelector(".dept-content").textContent = data.content;
      document.querySelector(".ceo-section p").textContent = data.ceo;
      document.querySelector(".notices h3").textContent = data.noticeTitle;

      const ul = document.querySelector(".notices ul");
      ul.innerHTML = "";
      data.notices.forEach(text => {
        const li = document.createElement("li");
        li.textContent = text;
        ul.appendChild(li);
      });

      document.querySelectorAll("[data-lang]").forEach(el => {
        el.style.display = el.getAttribute("data-lang") === lang ? "inline-block" : "none";
      });
    }

    window.onload = function() {
      const defaultLang = document.getElementById("languageSelect").value;
      updateLanguage(defaultLang);
      document.getElementById("languageSelect").addEventListener("change", e => {
        updateLanguage(e.target.value);
      });
    };
  </script>
</head>
<body>
  <div class="language-selector">
    <select id="languageSelect">
      <option value="mr">मराठी</option>
      <option value="en">English</option>
    </select>
  </div>

  <div class="header">
   <img src="zplogo.jpg" alt="ZP Logo" class="header-logo">
    <h2 data-lang="mr">जिल्हा परिषद लातूर</h2>
    <h2 data-lang="en" style="display: none;">Zilla Parishad Latur</h2>
  </div>

  <div class="top-bar"></div>

  <nav>
    <a href="index.php" data-lang="mr">मुख्यपृष्ठ</a>
    <a href="index.php" data-lang="en" style="display: none;">Home</a>
    <a href="index.php" data-lang="mr">सूचना फलक</a>
    <a href="index.php" data-lang="en" style="display: none;">Notice Board</a>
    <a href="index.php" data-lang="mr">संपर्क</a>
    <a href="index.php" data-lang="en" style="display: none;">Contact</a>
    <a href="noticeboard.php" data-lang="mr">बद्दल</a>
    <a href="noticeboard.php" data-lang="en" style="display: none;">About</a>
     <a href="kagadpatre.php" data-lang="mr">कागदपत्रे</a>
  <a href="kagadpatre.php" data-lang="en" style="display:none;">Documents</a>
  <a href="turism.php#notice-list" data-lang="mr" target="_blank">पर्यटन स्थळे</a>
    <a href="turism.php#notice-list" data-lang="en" style="display:none;" target="_blank">Tourism</a>
    
    
    
    
    <div class="dropdown">
      <a href="#" data-lang="mr">विभाग</a>
      <a href="#" data-lang="en" style="display: none;">Departments</a>
      <div class="dropdown-content">
        <a href="health.php">आरोग्य / Health</a>
        <a href="primary.php">प्राथमिक शिक्षण / Primary Education</a>
        <a href="secondary.php">माध्यमिक शिक्षण / Secondary Education</a>
        <a href="water.php">पाणीपुरवठा / Water Supply</a>
        <a href="agriculture.php">कृषी / Agriculture</a>
        <a href="rural.php">ग्रामविकास / Rural Development</a>
        <a href="egs.php">रोजगार हमी योजना / Employment Guarantee Scheme</a>
        <a href="animal.php">पशुसंवर्धन / Animal Husbandry</a>
        <a href="social.php">समाज कल्याण / Social Welfare</a>
        <a href="women.php">महिला व बाल कल्याण / Women & Child Welfare</a>
        <a href="finance.php">अर्थ / Finance</a>
        <a href="sanitation.php">जल व स्वच्छता / Water & Sanitation</a>
        <a href="construction.php">बांधकाम / Construction</a>
        <a href="drda.php">जिल्हा ग्रामीण विकास यंत्रणा / DRDA</a>
		<a href="samanya.php">सामान्य प्रशासन / General Administration</a>
      </div>
    </div>
  </nav>

  <h1></h1>
  <p class="dept-content"></p>

 

  <div class="ceo-section">
    <h2 data-lang="mr">आर्थिक अधिकारी</h2>
    <h2 data-lang="en" style="display: none;">Finance Officer</h2>
    <p></p>
  </div>
<!-- परिचय / Introduction Section -->

<div class="section-title" data-lang="mr">💰 परिचय</div>
<div class="section-title" data-lang="en" style="display:none;">💰 Introduction</div>

<div class="intro-content" data-lang="mr">
    वित्त विभाग हा जिल्हा परिषदेचा आर्थिक व्यवहार व निधी व्यवस्थापन पाहणारा प्रमुख विभाग आहे. 
    या विभागामार्फत विविध शासकीय योजना व प्रकल्पांसाठी निधीचे वाटप केले जाते तसेच खर्चावर देखरेख ठेवली जाते. 
    पारदर्शकता, उत्तरदायित्व आणि कार्यक्षमतेसाठी या विभागाचे कार्य अत्यंत महत्वाचे आहे.
</div>

<div class="intro-content" data-lang="en" style="display:none;">
    The Finance Department manages the financial transactions and fund allocation of the Zilla Parishad. 
    It allocates budgets for various government schemes and projects while ensuring proper expenditure monitoring. 
    Transparency, accountability, and efficiency are the key responsibilities of this department.
</div>


<!-- उद्दिष्टे / Objectives Section -->

<div class="section-title" data-lang="mr">🎯 उद्दिष्टे</div>
<div class="section-title" data-lang="en" style="display:none;">🎯 Objectives</div>

<div class="section-box">
  <ul class="objectives-list">
    <li>
      <span>📊</span>
      <span data-lang="mr">जिल्हा परिषदेच्या आर्थिक व्यवहारांचे नियोजन व व्यवस्थापन करणे</span>
      <span data-lang="en" style="display:none;">Plan and manage financial transactions of Zilla Parishad</span>
    </li>
    <li>
      <span>💵</span>
      <span data-lang="mr">विविध शासकीय योजनांसाठी निधीचे वाटप करणे</span>
      <span data-lang="en" style="display:none;">Allocate funds for government schemes</span>
    </li>
    <li>
      <span>🧾</span>
      <span data-lang="mr">खर्चावर देखरेख ठेवणे व लेखापरीक्षण करणे</span>
      <span data-lang="en" style="display:none;">Monitor expenditure and conduct audits</span>
    </li>
    <li>
      <span>✅</span>
      <span data-lang="mr">पारदर्शक व उत्तरदायी आर्थिक व्यवस्था ठेवणे</span>
      <span data-lang="en" style="display:none;">Maintain transparent and accountable financial system</span>
    </li>
  </ul>
</div>


<!-- CSS Design (Navy Blue theme for Finance) -->
<style>
  .section-title {
    font-size: 22px;
    font-weight: bold;
    margin: 20px 0 10px;
    color: #0d47a1; /* Navy Blue */
  }

  .intro-content {
    background: #f9f9f9;
    border-radius: 12px;
    padding: 15px 20px;
    font-size: 18px;
    line-height: 1.7;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
  }

  .section-box {
    background: #f9f9f9;
    border-radius: 12px;
    padding: 15px 20px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
  }

  .objectives-list {
    list-style: none;
    padding: 0;
  }

  .objectives-list li {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
    font-size: 18px;
  }

  .objectives-list li span:first-child {
    font-size: 24px;
    margin-right: 10px;
  }
</style>

  <div class="notices">
    <h3></h3>
    <ul></ul>
  </div>
</body>
</html>
