<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-lang="mr">जिल्हा परिषद लातूर</title>
  <title data-lang="en" style="display: none;">Zilla Parishad Latur</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    html {
      scroll-behavior: smooth; /*  smooth scroll enabled */
    } 

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #fceabb, #f8b500, #00c9ff, #92fe9d, #ff9a9e);
      background-size: 200% 200%;
      animation: gradientAnimation 15s ease infinite;
      color: #333;
    }

    @keyframes gradientAnimation {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    header {
      background-color: #003566;
      color: white;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      flex-wrap: wrap;
    }

    .header-logo {
      height: 60px;
      margin-right: 15px;
    }

    .header-content {
      text-align: center;
    }

    .building-photo {
      height: auto;
      width: 180px;
      margin-left: 15px;
    }

    .language-selector {
      position: absolute;
      top: 10px;
      right: 20px;
    }

    .language-selector select {
      padding: 6px 10px;
      font-weight: bold;
      border-radius: 5px;
      border: none;
    }

    nav {
      background: linear-gradient(to right, #ff416c, #ff4b2b);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 10px 20px;
      flex-wrap: wrap;
    }

    nav a, .dropdown {
      color: white;
      text-decoration: none;
      font-weight: bold;
      margin: 0 10px;
      padding: 8px 12px;
      border-radius: 8px;
      background-color: rgba(255, 255, 255, 0.2);
      transition: background 0.3s ease;
    }

    nav a:hover, .dropdown:hover {
      background-color: rgba(255, 255, 255, 0.4);
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: white;
      color: black;
      min-width: 220px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      z-index: 1;
      top: 100%;
      left: 0;
    }

    .dropdown-content a {
      padding: 12px 16px;
      display: block;
      text-decoration: none;
      color: #003566;
    }

    .dropdown-content a:hover {
      background-color: #ddd;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .hero {
      background: linear-gradient(to right, #00b4db, #0083b0);
      color: white;
      padding: 20px;
      font-size: 1.8rem;
      text-align: center;
      font-weight: bold;
    }

    .section {
      padding: 40px;
      text-align: center;
    }

    .section h2 {
      color: #003566;
    }

    .ceo-section {
      text-align: center;
    }

    .ceo-section img.ceo-img {
      width: 100%;
      max-width: 800px;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .ceo-section img.round {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      margin: 20px;
    }

    footer {
      background: linear-gradient(to right, #43cea2, #185a9d);
      color: white;
      text-align: center;
      padding: 20px;
    }

    .scrolling-banner {
      width: 100%;
      background: #ffe259;
      overflow: hidden;
      white-space: nowrap;
      box-shadow: inset 0 -1px 0 rgba(0,0,0,0.1);
      padding: 10px 0;
      position: relative;
    }

    .scrolling-text-inner {
      display: inline-block;
      padding-left: 100%;
      animation: scrollText 20s linear infinite;
      font-weight: bold;
      color: #003566;
      font-size: 1.1rem;
    }

    @keyframes scrollText {
      from {
        transform: translateX(0%);
      }
      to {
        transform: translateX(-100%);
      }
    }
	#addNoticeBtn {
  position: fixed;
  bottom: 30px;
  right: 30px;
  background-color: #ff4b2b;
  color: white;
  border: none;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  font-size: 30px;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  transition: background 0.3s ease;
}

#addNoticeBtn:hover {
  background-color: #ff416c;
}

  </style>

  <script>
    function switchLanguage(lang) {
      document.querySelectorAll('[data-lang]').forEach(el => {
        el.style.display = el.dataset.lang === lang ? 'block' : 'none';
      });
    }
    window.addEventListener('DOMContentLoaded', () => {
      switchLanguage('mr');
      document.getElementById('languageSelect').addEventListener('change', (e) => {
        switchLanguage(e.target.value);
      });
    });
  </script>
</head>
<body>
  <header>
    <div style="display: flex; align-items: center; justify-content: center; flex-direction: row; flex-wrap: wrap;">
     <img src="zplogo.jpg" alt="ZP Logo" class="header-logo">

      <div class="header-content">
        <h1 data-lang="mr">जिल्हा परिषद लातूर</h1>
        <h1 data-lang="en" style="display:none;">Zilla Parishad Latur</h1>
        <p data-lang="mr">डिजिटल सूचना व्यवस्थापन प्रणाली</p>
        <p data-lang="en" style="display:none;">Digital Notice Management System</p>
      </div>
    </div>
    <div class="language-selector">
      <select id="languageSelect">
        <option value="mr">मराठी</option>
        <option value="en">English</option>
      </select>
    </div>
  </header>

  <!-- ✅ nav टॅगमध्ये jump link जोडले -->
  <nav>
    <a href="#" data-lang="mr">मुख्यपृष्ठ</a>
    <a href="#" data-lang="en" style="display:none;">Home</a>
    <a href="noticeboard.php#notice-list" data-lang="mr" target="_blank">सूचना फलक</a>
    <a href="noticeboard.php#notice-list" data-lang="en" style="display:none;" target="_blank">Notice Board</a>
    
    <a href="Contact.php#notice-list" data-lang="mr" target="_blank">संपर्क</a>
    <a href="Contact.php#notice-list" data-lang="en" style="display:none;" target="_blank">Contact</a>
    
	<a href="about.php#notice-list" data-lang="mr" target="_blank">बद्दल</a>
    <a href="about.php#notice-list" data-lang="en" style="display:none;" target="_blank">About</a>
    

    <a href="kagadpatre.php#notice-list" data-lang="mr" target="_blank">कागदपत्रे</a>
    <a href="kagadpatre.php#notice-list" data-lang="en" style="display:none;" target="_blank">Documents</a>

    <a href="turism.php#notice-list" data-lang="mr" target="_blank">पर्यटन स्थळे</a>
    <a href="turism.php#notice-list" data-lang="en" style="display:none;" target="_blank">Tourism</a>
    
    <!-- ✅ Jump to CEO Section -->
    <a href="#ceo-section" data-lang="mr">प्रमुख अधिकारी</a>
    <a href="#ceo-section" data-lang="en" style="display:none;">Officials</a>

    <!-- विभाग dropdown -->
    <div class="dropdown" style="position: relative;">
      <span data-lang="mr" style="cursor:pointer;">विभाग</span>
      <span data-lang="en" style="display:none; cursor:pointer;">Departments</span>
      <div class="dropdown-content">
        <a href="health.php" target="_blank">आरोग्य विभाग / Health Department</a>
        <a href="primary.php" target="_blank">प्राथमिक शिक्षण / Primary Education</a>
        <a href="secondary.php" target="_blank">माध्यमिक शिक्षण / Secondary Education</a>
        <a href="water.php" target="_blank">पाणीपुरवठा विभाग / Water Supply</a>
        <a href="agriculture.php" target="_blank">कृषी विभाग / Agriculture</a>
        <a href="rural.php" target="_blank">ग्रामविकास / Rural Development</a>
        <a href="animal.php" target="_blank">पशुसंवर्धन / Animal Husbandry</a>
        <a href="social.php" target="_blank">समाज कल्याण / Social Welfare</a>
        <a href="women.php" target="_blank">महिला व बाल कल्याण / Women & Child Welfare</a>
        <a href="finance.php" target="_blank">अर्थ विभाग / Finance Department</a>
        <a href="sanitation.php" target="_blank">जल व स्वच्छता / Water & Sanitation</a>
        <a href="drda.php" target="_blank">जिल्हा ग्रामीण विकास यंत्रणा / DRDA</a>
        <a href="construction.php" target="_blank">बांधकाम विभाग / Construction Department</a>
		<a href="samanya.php">सामान्य प्रशासन / General Administration</a>
          
      </div>
    </div>
  </nav>

  <!-- ✅ Scrolling Text Banner -->
  <div class="scrolling-banner">
    <div class="scrolling-text-inner">
      🔔 जिल्हा परिषद लातूर - नवीन योजना सुरू झाल्या आहेत | डिजिटल सूचना फलक लवकरच उपलब्ध होणार आहे | संपर्कासाठी हेल्पलाइन नंबर वापरा |
      🔔 Zilla Parishad Latur – New schemes have been launched | Digital notice board will be available soon | Use the helpline number for contact |
    </div>
  </div>

  <!-- विभाग माहिती दाखवणारा भाग -->
  <section id="department-info" class="section" style="display: none;">
    <h2 id="dept-title"></h2>
    <p id="dept-content"></p>
  </section>

  <!-- JavaScript विभाग - तुमचंच आहे जसंच्या तसं ठेवले आहे -->
  <script>
    const departmentData = {
      // (No changes made here – your original department data kept as is)
    };

    function showDepartment(deptKey) {
      const lang = document.getElementById('languageSelect').value;
      const data = departmentData[deptKey];
      if (!data) return;

      document.getElementById('department-info').style.display = 'block';
      document.getElementById('dept-title').innerText = lang === 'mr' ? data.title_mr : data.title_en;
      document.getElementById('dept-content').innerText = lang === 'mr' ? data.content_mr : data.content_en;
    }
  </script>

  <div class="hero">
    <div data-lang="mr">ZP Latur - डिजिटल सेवा नागरिकांसाठी</div>
    <div data-lang="en" style="display:none;">ZP Latur - Digital Services for Citizens</div>
  </div>

  <!-- ✅ id जोडले: ceo-section -->
  <section class="section ceo-section" id="ceo-section">
     <img src="bulding.jpg" alt="ZP Bulding" class="ceo-img">
    <h2 data-lang="mr">मुख्य कार्यकारी अधिकारी,जिल्हा परिषद लातूर</h2>
    <h2 data-lang="en" style="display:none;">Chief Executive Officer</h2>
    
    
     <img src=" ceo.png.jpg" alt="CEO" class="round">
    <p data-lang="mr">श्री. राहुल कुमार मीना, भा.प्र.से - मुख्य कार्यकारी अधिकारी,जिल्हा परिषद लातूर</p>
    <p data-lang="en" style="display:none;">Mr. Rahul Kumar Meena, I.A.S. - Chief Executive Officer, Zilla Parishad Latur</p>

    <h2 data-lang="mr">उपमुख्य कार्यकारी अधिकारी,जिल्हा परिषद लातूर</h2>
    <h2 data-lang="en" style="display:none;">Deputy CEO</h2>
   
   
     <img src="co ceo.png.jpg" alt="Co-CEO" class="round">
    <p data-lang="mr">श्री. एस.एस.वाखर्डे  - उपमुख्य कार्यकारी अधिकारी,जिल्हा परिषद लातूर</p>
    <p data-lang="en" style="display:none;">Mr. Shyam Wakharde - Deputy CEO</p>
  </section>

  <footer>
    <p data-lang="mr">© 2025 जिल्हा परिषद लातूर</p>
    <p data-lang="en" style="display:none;">© 2025 Zilla Parishad Latur</p>
  </footer>


</body>
</html>
