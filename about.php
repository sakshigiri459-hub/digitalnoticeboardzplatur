<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About | जिल्हा परिषद लातूर</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #a1ffce, #faffd1);
    }

    header {
      background-color: #003366;
      color: white;
      padding: 20px 0;
      text-align: center;
      position: relative;
    }

    header img {
      height: 70px;
      vertical-align: middle;
    }

    header h1 {
      display: inline;
      margin-left: 15px;
      font-size: 28px;
    }

    header p {
      margin: 5px;
      font-size: 16px;
    }

    .navbar {
      background: linear-gradient(to right, #ff416c, #ff4b2b);
      display: flex;
      justify-content: center;
      padding: 10px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .navbar .nav-btn,
    .navbar .dropbtn {
      color: white;
      background-color: rgba(255, 255, 255, 0.2);
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 10px;
      font-weight: bold;
      transition: 0.3s;
      border: none;
      cursor: pointer;
      font-size: 16px;
    }

    .navbar .nav-btn:hover,
    .navbar .dropbtn:hover {
      background-color: rgba(255, 255, 255, 0.4);
    }

    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #ff6a6a;
      min-width: 160px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      z-index: 1;
      border-radius: 10px;
    }

    .dropdown-content a {
      color: white;
      padding: 10px 15px;
      text-decoration: none;
      display: block;
      font-weight: bold;
    }

    .dropdown-content a:hover {
      background-color: #ff7f7f;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .ticker {
      background-color: yellow;
      color: black;
      font-weight: bold;
      padding: 5px;
      overflow: hidden;
      white-space: nowrap;
    }

    .ticker span {
      display: inline-block;
      animation: scroll 15s linear infinite;
    }

    @keyframes scroll {
      from { transform: translateX(100%); }
      to { transform: translateX(-100%); }
    }

    .content {
      padding: 20px;
    }

    .card {
      background-color: #e6fff5;
      padding: 20px;
      margin: 20px auto;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      max-width: 800px;
    }

    .card h2 {
      color: #00695c;
      border-bottom: 1px solid #00695c;
      padding-bottom: 5px;
    }

    .lang-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
    }

    .lang-toggle select {
      padding: 5px 10px;
      font-weight: bold;
      border-radius: 5px;
      border: none;
      background-color: #ffffff;
      cursor: pointer;
    }

    .lang-toggle select:hover {
      background-color: #eee;
    }

    /* Gallery & Modal */
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .place-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: 0.3s;
      cursor: pointer;
      overflow: hidden;
      text-align: center;
    }

    .place-card:hover {
      transform: scale(1.05);
    }

    .place-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .place-card h3 {
      margin: 10px 0 5px;
      color: #00695c;
    }

    .place-card p {
      color: #444;
      font-size: 14px;
      padding-bottom: 10px;
    }

    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .modal-content {
      background: white;
      padding: 20px;
      border-radius: 15px;
      max-width: 800px;
      width: 90%;
      overflow-y: auto;
      max-height: 90vh;
    }

    .close-btn {
      float: right;
      font-size: 24px;
      cursor: pointer;
      color: red;
    }
  </style>
</head>
<body>

<header>
  <img src="zplogo.jpg" alt="ZP Logo" class="header-logo">
  <h1 data-lang="mr">जिल्हा परिषद लातूर</h1>
  <h1 data-lang="en" style="display:none;">Zilla Parishad Latur</h1>
  <p data-lang="mr">डिजिटल सूचना व्यवस्थापन प्रणाली</p>
  <p data-lang="en" style="display:none;">Digital Notice Management System</p>

  <div class="lang-toggle">
    <select onchange="setLanguage(this.value)">
      <option value="mr">मराठी</option>
      <option value="en">English</option>
    </select>
  </div>
</header>

<div class="navbar">
  <a href="index.php" class="nav-btn" data-lang="mr">मुख्यपृष्ठ</a>
  <a href="index.php" class="nav-btn" data-lang="en" style="display:none;">Home</a>

  <a href="noticeboard.php" class="nav-btn" data-lang="mr">सूचना फलक</a>
  <a href="noticeboard.php" class="nav-btn" data-lang="en" style="display:none;">Notice Board</a>

  <a href="contact.php" class="nav-btn" data-lang="mr">संपर्क</a>
  <a href="contact.php" class="nav-btn" data-lang="en" style="display:none;">Contact</a>

  <a href="about.php" class="nav-btn" data-lang="mr">बद्दल</a>
  <a href="about.php" class="nav-btn" data-lang="en" style="display:none;">About</a>

  <div class="dropdown">
    <button class="dropbtn" data-lang="mr">विभाग ▾</button>
    <button class="dropbtn" data-lang="en" style="display:none;">Departments ▾</button>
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
</div>

<div class="ticker">
  <span>🔔 सूचना सुरू झाल्या आहेत / Digital notice board coming soon / संपर्कासाठी हेल्पलाईन वापरा 📞</span>
</div>

<div class="content">
  <div class="card">
    <h2 data-lang="mr">जिल्हा परिषद लातूर विषयी</h2>
    <h2 data-lang="en" style="display:none;">About Zilla Parishad Latur</h2>
    <p data-lang="mr">जिल्हा परिषद लातूर ही महाराष्ट्रातील लातूर जिल्ह्यातील ग्रामीण विकास आणि प्रशासनासाठी जबाबदार प्रशासकीय संस्था आहे.</p>
    <p data-lang="en" style="display:none;">Zilla Parishad Latur is the administrative body responsible for rural development and governance in Latur district of Maharashtra.</p>
  </div>

  <div class="card">
    <h2 data-lang="mr">आमचे ध्येय</h2>
    <h2 data-lang="en" style="display:none;">Our Mission</h2>
    <p data-lang="mr">ग्रामीण भागात सर्वसमावेशक आणि शाश्वत विकास सुनिश्चित करणे.</p>
    <p data-lang="en" style="display:none;">To ensure inclusive and sustainable development in rural areas.</p>
  </div>

  <div class="card">
    <h2 data-lang="mr">आमचा कॅम्पस</h2>
    <h2 data-lang="en" style="display:none;">Our Campus</h2>
    <p data-lang="mr">लातूर शहरात प्रशासकीय कार्यालय असून ते विविध विभागांचे संचालन करते.</p>
    <p data-lang="en" style="display:none;">The administrative office is located in Latur city and houses various departmental offices.</p>
  </div>

  <div class="card">
    <h2 data-lang="mr">लातूर जिल्ह्यातील प्रसिद्ध स्थळे</h2>
    <h2 data-lang="en" style="display:none;">Famous Places in Latur District</h2>

    <div class="gallery-grid">
      <div class="place-card" onclick="openDetails('sanjeevani')">
        <img src="bhajipala.jpg" alt="संजिवनी भाजीपाला बेट" />
        <h3>संजिवनी भाजीपाला बेट</h3>
        <p>वडवळ नागनाथ</p>
      </div>

      <div class="place-card" onclick="openDetails('chakurpark')">
        <img src="chakur.png" alt="चाकूर अम्यूजमेंट पार्क" />
        <h3>चाकूर अम्यूजमेंट पार्क</h3>
        <p>चाकूर</p>
      </div>

      <div class="place-card" onclick="openDetails('kharosa')">
        <img src="kharosa.jpg" alt="खरोजा लेणी" />
        <h3>खरोजा लेणी</h3>
        <p>रेणापूर</p>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="detailsModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeDetails()">&times;</span>
    <div id="modalDetails"></div>
  </div>
</div>

<script>
let currentLang = "mr";

function setLanguage(lang) {
  currentLang = lang;
  document.querySelectorAll("[data-lang]").forEach(el => {
    el.style.display = el.getAttribute("data-lang") === lang ? "" : "none";
  });
}

function openDetails(place) {
  const modal = document.getElementById("detailsModal");
  const content = document.getElementById("modalDetails");
  modal.style.display = "flex";

  let info = "";

  if (place === "sanjeevani") {
    info = `
      <div data-lang="mr">
        <h2>संजिवनी भाजीपाला बेट</h2>
        <img src="bhajipala.jpg" style="width:100%; border-radius:10px; margin:10px 0;">
        <p>वडवळ नागनाथ येथील हे ठिकाण नैसर्गिक सौंदर्य आणि भाजीपाल्याच्या शेतीसाठी प्रसिद्ध आहे.</p>
      </div>

      <div data-lang="en" style="display:none;">
        <h2>Sanjeevani Vegetable Island</h2>
        <img src="bhajipala.jpg" style="width:100%; border-radius:10px; margin:10px 0;">
        <p>This location near Wadwal Nagnath is famous for its greenery and vegetable cultivation.</p>
      </div>`;
  }

  else if (place === "chakurpark") {
    info = `
      <div data-lang="mr">
        <h2>चाकूर अम्यूजमेंट पार्क</h2>
        <img src="chakur.png" style="width:100%; border-radius:10px; margin:10px 0;">
        <p>लातूर जिल्ह्यातील प्रसिद्ध वॉटर पार्क, झुलते आणि मनोरंजनाचे केंद्र.</p>
      </div>

      <div data-lang="en" style="display:none;">
        <h2>Chakur Amusement Park</h2>
        <img src="chakur.png" style="width:100%; border-radius:10px; margin:10px 0;">
        <p>The most popular amusement and water park in Latur district.</p>
      </div>`;
  }

  else if (place === "kharosa") {
    info = `
      <div data-lang="mr">
        <h2>खरोजा लेणी</h2>
        <img src="kharosa.jpg" style="width:100%; border-radius:10px; margin:10px 0;">
        <p>रेणापूर तालुक्यातील प्राचीन बुद्ध लेणी आणि शिल्पकला असलेले पर्यटन स्थळ.</p>
      </div>

      <div data-lang="en" style="display:none;">
        <h2>Kharosa Caves</h2>
        <img src="kharosa.jpg" style="width:100%; border-radius:10px; margin:10px 0;">
        <p>Ancient Buddhist caves with artistic stone carvings located in Renapur Taluka, Latur.</p>
      </div>`;
  }

  content.innerHTML = info;
  setLanguage(currentLang); // ensure modal follows current language
}

function closeDetails() {
  document.getElementById("detailsModal").style.display = "none";
}
</script>

</body>
</html>
