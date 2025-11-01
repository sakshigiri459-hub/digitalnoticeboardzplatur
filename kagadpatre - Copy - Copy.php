<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-lang="mr">कागदपत्रे | जिल्हा परिषद लातूर</title>
  <title data-lang="en" style="display:none;">Documents | Zilla Parishad Latur</title>

  <style>
    html { scroll-behavior: smooth; }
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
    .header-logo { height: 60px; margin-right: 15px; }
    .header-content { text-align: center; }
    .language-selector { position: absolute; top: 10px; right: 20px; }
    .language-selector select {
      padding: 6px 10px; font-weight: bold;
      border-radius: 5px; border: none;
    }

    nav {
      background: linear-gradient(to right, #ff416c, #ff4b2b);
      display: flex; justify-content: center;
      align-items: center; padding: 10px 20px; flex-wrap: wrap;
    }
    nav a {
      color: white; text-decoration: none; font-weight: bold;
      margin: 0 10px; padding: 8px 12px;
      border-radius: 8px; background-color: rgba(255,255,255,0.2);
      transition: background 0.3s ease;
    }
    nav a:hover { background-color: rgba(255,255,255,0.4); }

    .scrolling-banner {
      width: 100%; background: yellow;
      overflow: hidden; white-space: nowrap;
      padding: 10px 0; position: relative;
    }
    .scrolling-text-inner {
      display: inline-block;
      padding-left: 100%;
      animation: scrollText 20s linear infinite;
      font-weight: bold;
      color: blue;
      font-size: 1.1rem;
    }
    @keyframes scrollText {
      from { transform: translateX(0%); }
      to { transform: translateX(-100%); }
    }

    table {
      width: 95%; margin: 40px auto;
      border-collapse: collapse;
      background-color: rgba(255,255,255,0.9);
      border-radius: 10px; overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    th, td {
      text-align: left; padding: 12px; border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #f7b100; color: black; font-size: 1.1em;
    }
    tr:nth-child(even) { background-color: rgba(240,240,240,0.7); }
    .download-icon {
      text-decoration: none; color: #003566; font-weight: bold;
    }
    .download-icon:hover { color: #007BFF; }
    footer {
      background: linear-gradient(to right, #43cea2, #185a9d);
      color: white; text-align: center; padding: 20px;
    }
  </style>

  <script>
    function switchLanguage(lang) {
      document.querySelectorAll('[data-lang]').forEach(el => {
        el.style.display = el.dataset.lang === lang ? 'block' : 'none';
      });

      // Scroll text बदलणे
      const scrollMr = document.querySelector('.scrolling-text-mr');
      const scrollEn = document.querySelector('.scrolling-text-en');
      if (lang === 'mr') {
        scrollMr.style.display = 'inline-block';
        scrollEn.style.display = 'none';
      } else {
        scrollMr.style.display = 'none';
        scrollEn.style.display = 'inline-block';
      }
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
    <img src="zplogo.jpg" alt="ZP Logo" class="header-logo">
    <div class="header-content">
      <h1 data-lang="mr">जिल्हा परिषद लातूर</h1>
      <h1 data-lang="en" style="display:none;">Zilla Parishad Latur</h1>
      <p data-lang="mr">डिजिटल सूचना व्यवस्थापन प्रणाली</p>
      <p data-lang="en" style="display:none;">Digital Notice Management System</p>
    </div>
    <div class="language-selector">
      <select id="languageSelect">
        <option value="mr">मराठी</option>
        <option value="en">English</option>
      </select>
    </div>
  </header>

  <nav>
  <a href="index.php" data-lang="mr">मुख्यपृष्ठ</a>
  <a href="index.php" data-lang="en" style="display:none;">index</a>

  <a href="noticeboard.php" data-lang="mr">सूचना फलक</a>
  <a href="noticeboard.php" data-lang="en" style="display:none;">Notice Board</a>

  <a href="kagadpatre.php" data-lang="mr">कागदपत्रे</a>
  <a href="kagadpatre.php" data-lang="en" style="display:none;">Documents</a>

  <a href="about.php" data-lang="mr">बद्दल</a>
  <a href="about.php" data-lang="en" style="display:none;">About</a>

  <a href="contact.php" data-lang="mr">संपर्क</a>
  <a href="contact.php" data-lang="en" style="display:none;">Contact</a>

  <a href="turism.php#notice-list" data-lang="mr" target="_blank">पर्यटन स्थळे</a>
    <a href="turism.php#notice-list" data-lang="en" style="display:none;" target="_blank">Tourism</a>
    

    
  
</nav>


  <!-- Scrolling Banner (dual language) -->
  <div class="scrolling-banner">
    <div class="scrolling-text-inner scrolling-text-mr">
      📢 जिल्हा परिषद लातूर मध्ये आपले स्वागत आहे | नागरिक सेवांसाठी आपल्या जवळच्या कार्यालयाला भेट द्या |
    </div>
    <div class="scrolling-text-inner scrolling-text-en" style="display:none;">
      📢 Welcome to Zilla Parishad Latur | Visit your nearest ZP office for citizen services |
    </div>
  </div>

  <section style="padding: 40px; text-align:center;">
    <h2 data-lang="mr">नागरिकांची सनद / Citizen Charter</h2>
    <h2 data-lang="en" style="display:none;">Citizen Charter Documents</h2>
    <p data-lang="mr">खाली विभागनिहाय कागदपत्रांची यादी दिली आहे.</p>
    <p data-lang="en" style="display:none;">Below is the list of department-wise documents.</p>
  </section>

  <!-- Document Table -->
  <table>
      <thead>
        <tr><th>विभागाचे नाव</th><th>तारीख</th><th>पहा / डाउनलोड</th></tr>
      </thead>
      <tbody>
        <tr><td><a href="samanya.php" target="_blank">सामान्य प्रशासन विभाग</a></td><td>21/08/2025</td><td><a href="pdf/samanya.pdf" class="download-icon" target="_blank">PDF (527 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="health.php" target="_blank">आरोग्य विभाग</a></td><td>21/08/2025</td><td><a href="pdf/health.pdf" class="download-icon" target="_blank">PDF (114 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="primary.php" target="_blank">प्राथमिक शिक्षण</a></td><td>21/08/2025</td><td><a href="pdf/primary.pdf" class="download-icon" target="_blank">PDF (320 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="secondary.php" target="_blank">माध्यमिक शिक्षण</a></td><td>21/08/2025</td><td><a href="pdf/secondary.pdf" class="download-icon" target="_blank">PDF (450 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="water.php" target="_blank">पाणीपुरवठा विभाग</a></td><td>21/08/2025</td><td><a href="pdf/water.pdf" class="download-icon" target="_blank">PDF (270 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="agriculture.php" target="_blank">कृषी विभाग</a></td><td>21/08/2025</td><td><a href="pdf/agriculture.pdf" class="download-icon" target="_blank">PDF (608 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="rural.php" target="_blank">ग्रामविकास</a></td><td>21/08/2025</td><td><a href="pdf/rural.pdf" class="download-icon" target="_blank">PDF (512 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="animal.php" target="_blank">पशुसंवर्धन</a></td><td>21/08/2025</td><td><a href="pdf/animal.pdf" class="download-icon" target="_blank">PDF (490 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="social.php" target="_blank">समाज कल्याण</a></td><td>21/08/2025</td><td><a href="pdf/social.pdf" class="download-icon" target="_blank">PDF (733 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="women.php" target="_blank">महिला व बाल कल्याण</a></td><td>21/08/2025</td><td><a href="pdf/women.pdf" class="download-icon" target="_blank">PDF (390 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="finance.php" target="_blank">अर्थ विभाग</a></td><td>21/08/2025</td><td><a href="pdf/finance.pdf" class="download-icon" target="_blank">PDF (410 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="sanitation.php" target="_blank">जल व स्वच्छता</a></td><td>21/08/2025</td><td><a href="pdf/sanitation.pdf" class="download-icon" target="_blank">PDF (250 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="drda.php" target="_blank">जिल्हा ग्रामीण विकास यंत्रणा</a></td><td>21/08/2025</td><td><a href="pdf/drda.pdf" class="download-icon" target="_blank">PDF (300 KB) 📄 ⬇️</a></td></tr>
        <tr><td><a href="construction.php" target="_blank">बांधकाम विभाग</a></td><td>21/08/2025</td><td><a href="pdf/construction.pdf" class="download-icon" target="_blank">PDF (540 KB) 📄 ⬇️</a></td></tr>
      </tbody>
    </table>
  <footer>
    <p data-lang="mr">© 2025 जिल्हा परिषद लातूर | सर्व हक्क राखीव</p>
    <p data-lang="en" style="display:none;">© 2025 Zilla Parishad Latur | All Rights Reserved</p>
  </footer>
</body>
</html>
