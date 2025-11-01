<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Health Department / आरोग्य विभाग</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #c2e9fb, #a1c4fd);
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
      height: 300px;
      position: relative;
    }
    .photos img {
      width: 450px;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
      opacity: 0;
      transition: opacity 1s ease-in-out;
      position: absolute;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
    }
    .photos img.active {
      opacity: 1;
      z-index: 1;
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
	/* परिचय (Introduction) box */
.intro-box{
  background:#ffffff;          /* पांढरा बॉक्स */
  border-radius:12px;
  padding:20px;
  max-width: 980px;
  margin:20px auto;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
}
.intro-title{
  font-white:700;
  font-size:20px;
  color:#c30000;               /* हेडिंग लाल */
  margin-bottom:10px;
}
.intro-content{
  color:#0b3a6f;               /* मजकूर निळा */
  line-height:1.6;
  font-size:16px;
}
/* official website सारखा look देण्यासाठी */
.section-title {
  background: #ff8c00;   /* नारंगी रंग */
  color: white;
  font-size: 20px;
  font-weight: bold;
  padding: 12px 16px;
  border-radius: 6px 6px 0 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

.section-box {
  background: white;
  padding: 18px;
  border-radius: 0 0 6px 6px;
  margin-bottom: 20px;
  line-height: 1.7;
  font-size: 16px;
  color: #333;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.highlight-box {
  background: #fdfdfd;
  border-left: 4px solid green;
  padding: 12px 16px;
  margin-top: 12px;
  border-radius: 4px;
}

.objectives-list {
  list-style: none;
  padding-left: 0;
  margin: 0;
}
.objectives-list li {
  background: #fdfdfd;
  margin-bottom: 8px;
  padding: 10px 14px;
  border-left: 4px solid #17a2b8;
  border-radius: 4px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 15px;
}
.objectives-list li span {
  font-size: 18px;
}

  </style>
  <script>
    const languageData = {
      mr: {
        heading: "आरोग्य विभाग",
        topBar: "आपण सध्या आरोग्य विभाग पाहत आहात",
        content: "आरोग्य विभाग जिल्ह्यातील नागरिकांच्या आरोग्य सेवा, दवाखाने, लसीकरण, माता-बाल संगोपन, व सुसज्ज प्राथमिक आरोग्य केंद्रांची जबाबदारी पार पाडतो.",
        ceo: "डॉ. डी.बी. शिंदे	- जिल्हा आरोग्य अधिकारी, जिल्हा परिषद लातूर",
        noticeTitle: "सूचना",
        notices: [
          "20 जुलै रोजी मोफत आरोग्य तपासणी शिबिर होणार आहे.",
          "1 ऑगस्टपासून लसीकरण मोहीम राबवण्यात येणार आहे."
        ]
      },
      en: {
        heading: "Health Department",
        topBar: "You are currently viewing the Health Department",
        content: "The Health Department oversees hospitals, vaccination, mother-child care, and primary health centers in the district.",
        ceo: "Dr. D.B. Shinde - District Health Officer, Zilla Parishad Latur",
        noticeTitle: "Notices",
        notices: [
          "Free health checkup camp on July 20.",
          "Vaccination campaign will start from August 1."
        ]
      }
    };

    window.onload = function () {
      const defaultLang = document.getElementById("languageSelect").value;
      updateLanguage(defaultLang);
      document.getElementById("languageSelect").addEventListener("change", e => {
        updateLanguage(e.target.value);
      });

      const slides = document.querySelectorAll(".photos img");
      let current = 0;
      slides[current].classList.add("active");

      setInterval(() => {
        slides[current].classList.remove("active");
        current = (current + 1) % slides.length;
        slides[current].classList.add("active");
      }, 4000);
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
    <a href="noticeboard.php" data-lang="mr">सूचना फलक</a>
    <a href="noticeboard.php" data-lang="en" style="display: none;">Notice Board</a>
     <a href="contact.php" data-lang="mr">संपर्क</a>
    <a href="contact.php" data-lang="en" style="display: none;">Contact</a>
    <a href="about.php" data-lang="mr">बद्दल</a>
    <a href="about.php" data-lang="en" style="display: none;">About</a>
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
        <a href="egs.php">रोजगार हमी योजना / EGS</a>
        <a href="animal.php">पशुसंवर्धन / Animal Husbandry</a>
        <a href="social.php">समाज कल्याण / Social Welfare</a>
        <a href="women.php">महिला व बाल कल्याण / Women & Child Welfare</a>
        <a href="finance.php">अर्थ / Finance</a>
        <a href="sanitation.php">जल व स्वच्छता / Sanitation</a>
        <a href="construction.php">बांधकाम / Construction</a>
        <a href="drda.php">ग्रामीण विकास यंत्रणा / DRDA</a>
		<a href="samanya.php">सामान्य प्रशासन / General Administration</a>
      </div>
    </div>
  </nav>

  <h1></h1>
  <p class="dept-content"></p>

 
  <div class="ceo-section">
    <h2 data-lang="mr">आरोग्य अधिकारी</h2>
    <h2 data-lang="en" style="display: none;">Health Officer</h2>
    <p></p>
  </div>
<!-- Container for Row -->
<div class="section-row">

  <!-- परिचय / Introduction Section -->
<div class="section-title" data-lang="mr">📋 परिचय</div>
<div class="section-title" data-lang="en" style="display:none;">📋 Introduction</div>

<div class="section-box">
  <p data-lang="mr">
    जिल्हा परिषद, लातूरचा आरोग्य विभाग हा एक महत्त्वाचा विभाग असून ग्रामीण नागरिकांना दर्जेदार व सुलभ आरोग्य सेवा प्रदान करण्याचे कार्य करत आहे...
  </p>
  <p data-lang="en" style="display:none;">
    The Health Department of Zilla Parishad, Latur, is an important department that provides quality and accessible health services to rural citizens...
  </p>

  <div class="highlight-box">
    <p data-lang="mr">
      लातूर जिल्ह्यात एकूण ४६ प्राथमिक आरोग्य केंद्रे व २५२ उपकेंद्रे कार्यरत आहेत...
    </p>
    <p data-lang="en" style="display:none;">
      In Latur district, a total of 46 Primary Health Centers and 252 Sub-centers are operational...
    </p>
  </div>
</div>


<!-- उद्दिष्टे / Objectives Section -->
<div class="section-title" data-lang="mr">👁️ उद्दिष्टे</div>
<div class="section-title" data-lang="en" style="display:none;">👁️ Objectives</div>

<div class="section-box">
  <ul class="objectives-list">
    <li>
      <span>💊</span>
      <span data-lang="mr">सर्वसामान्य नागरिकांना मूलभूत आरोग्य सेवा उपलब्ध करून देणे</span>
      <span data-lang="en" style="display:none;">Providing basic healthcare services to all citizens</span>
    </li>
    <li>
      <span>📄</span>
      <span data-lang="mr">राष्ट्रीय व राज्यस्तरीय आरोग्य योजना प्रभावीपणे राबविणे</span>
      <span data-lang="en" style="display:none;">Implementing national and state-level health schemes effectively</span>
    </li>
    <li>
      <span>👶</span>
      <span data-lang="mr">बालक व मातांचे आरोग्य सुधारण्यासाठी प्रभावी कार्यक्रम</span>
      <span data-lang="en" style="display:none;">Effective programs to improve child and maternal health</span>
    </li>
    <li>
      <span>🦠</span>
      <span data-lang="mr">रोग नियंत्रण व प्रतिबंधक उपाययोजना</span>
      <span data-lang="en" style="display:none;">Disease control and preventive measures</span>
    </li>
  </ul>
</div>




  <div class="notices">
    <h3></h3>
    <ul></ul>
  </div>
 


</body>
</html>
