<!DOCTYPE html>
<html lang="mr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>जिल्हा परिषद लातूर - पर्यटन स्थळे</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

body{
  animation:bgChange 12s ease-in-out infinite;
  background:linear-gradient(135deg,#002f6c,#004e92);
  color:#fff;
  transition:all 0.5s;
}

@keyframes bgChange{
  0%{background:linear-gradient(135deg,#002f6c,#004e92);}
  33%{background:linear-gradient(135deg,#004e92,#0079a6);}
  66%{background:linear-gradient(135deg,#0079a6,#00a6c9);}
  100%{background:linear-gradient(135deg,#002f6c,#004e92);}
}

header{
  text-align:center;
  padding:40px 20px 20px;
  position:relative;
}
header img{
  height:80px;
  margin-bottom:10px;
}
header h1{
  font-size:28px;
  margin:0;
}
header h2{
  font-size:16px;
  color:#e0e0e0;
  margin-top:5px;
}

.toggle-btn{
  position:absolute;
  right:20px;
  top:20px;
  background:#fff;
  color:#003466;
  border:none;
  border-radius:20px;
  padding:8px 15px;
  font-weight:bold;
  cursor:pointer;
  transition:0.3s;
}
.toggle-btn:hover{background:#ffe1e1;}

.navbar{
  background:#ff7b85;
  padding:12px;
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:12px;
}
.navbar a,.dropbtn{
  background:#fff2f2;
  color:#c90000;
  text-decoration:none;
  padding:8px 16px;
  font-weight:bold;
  border-radius:6px;
}
.navbar a:hover,.dropbtn:hover{background:#ffe1e1;}

.dropdown{position:relative;display:inline-block;}
.dropdown-content{
  display:none;
  position:absolute;
  background:#fff;
  min-width:200px;
  box-shadow:0 4px 8px rgba(0,0,0,0.2);
  border-radius:6px;
  z-index:10;
}
.dropdown-content a{
  color:#c90000;
  padding:10px;
  text-decoration:none;
  display:block;
}
.dropdown-content a:hover{background:#ffe1e1;}
.dropdown:hover .dropdown-content{display:block;}

.notice{
  background:#ffea61;
  color:#111;
  font-weight:bold;
  padding:8px;
  text-align:center;
  overflow:hidden;
  white-space:nowrap;
}
.notice marquee{
  font-size:15px;
}

.banner{
  text-align:center;
  font-size:26px;
  font-weight:bold;
  color:white;
  background:rgba(255,255,255,0.1);
  padding:15px;
  margin-top:10px;
}

.tour-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:18px;
  padding:20px;
}
.card{
  background:white;
  border-radius:12px;
  overflow:hidden;
  transition:0.3s;
  color:#333;
  cursor:pointer;
}
.card:hover{transform:scale(1.03);}
.card img{
  width:100%;
  height:170px;
  object-fit:cover;
}
.card .info{text-align:center;padding:10px;background:#ebfff1;}
.card h3{color:#005c49;font-size:20px;}
.card p{color:#555;font-size:14px;margin-top:3px;}
/* ===== Modal Popup Box Styling ===== */
.modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-box {
  background: #fff;
  color: #222;
  padding: 20px 30px;
  border-radius: 10px;
  max-width: 600px;
  width: 90%;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  text-align: center;
  animation: fadeIn 0.3s ease-in-out;
}

.modal-box h2 {
  color: #004e92;
  margin-bottom: 10px;
}

.modal-box p {
  font-size: 15px;
  color: #444;
  line-height: 1.6;
}

.close {
  position: absolute;
  top: 20px;
  right: 30px;
  font-size: 28px;
  color: #fff;
  cursor: pointer;
  font-weight: bold;
}

@keyframes fadeIn {
  from {opacity: 0; transform: scale(0.9);}
  to {opacity: 1; transform: scale(1);}
}

</style>
</head>

<body>

<header>
<div class="header-center">
<img src="zplogo.jpg">
<div id="title">जिल्हा परिषद लातूर</div>
</div>
<button class="toggle-btn" onclick="toggleLang()">ENG / मराठी</button>
</header>



<!-- ⭐ NAVBAR -->
<!-- ⭐ NAVBAR (Bilingual with Departments Dropdown) -->
<div class="navbar">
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
  <!-- ✅ Dropdown Menu -->
  <div class="dropdown">
    <button class="dropbtn" data-lang="mr">विभाग</button>
    <button class="dropbtn" data-lang="en" style="display:none;">Departments</button>
    <div class="dropdown-content">
      <a href="health.php">आरोग्य / Health</a>
      <a href="primary.php">प्राथमिक शिक्षण / Primary</a>
      <a href="secondary.php">माध्यमिक / Secondary</a>
      <a href="water.php">पाणीपुरवठा / Water</a>
      <a href="agriculture.php">कृषी / Agriculture</a>
      <a href="rural.php">ग्रामविकास / Rural Dev</a>
      <a href="animal.php">पशुसंवर्धन / Animal</a>
      <a href="social.php">समाजकल्याण / Social</a>
      <a href="women.php">महिला व बालकल्याण</a>
      <a href="sanitation.php">स्वच्छता / Sanitation</a>
      <a href="construction.php">बांधकाम / Construction</a>
      <a href="finance.php">अर्थ / Finance</a>
      <a href="drda.php">DRDA</a>
      <a href="samanya.php">सामान्य प्रशासन</a>
    </div>
  </div>
</div>


<div class="notice">
<marquee id="marq">🎉 जिल्हा परिषद लातूर – नवीन योजना उपलब्ध | डिजिटल नोटीस बोर्ड लवकरच सुरु होईल 🎉</marquee>
</div>

<div class="banner" id="banner">लातूर - पर्यटन स्थळे व माहिती</div>

<div class="tour-grid" id="places"></div>

<div class="modal" id="modal">
<div class="modal-box">
<span class="close" onclick="closeModal()">&times;</span>
<h2 id="mTitle"></h2>
<p id="mText"></p>
</div>
</div>

<script>
const data = {
  "mr":[
    ["औसा किल्ला","औसा किल्ला (भुईकोट किल्ला) लातूर जिल्ह्यातील औसा शहरात स्थित आहे. हा किल्ला जमिनीच्या पातळीपेक्षा खाली खोदून बनवला गेलेला आहे त्यामुळे दूरून दिसत नाही; यासाठीच त्याला भुईकोट म्हणतात. किल्ला बहमनी काळात सुमारे १४६९ मध्ये बांधला गेला आणि नंतर निजामशाही व मुघल इत्यादी राज्यांनी त्याचा वापर केला. येथे खोल खंदक, भक्कम तटबंदी व दालनीनुमा रचना आढळते; काही भाग आजही चांगल्या स्थितीत आहेत आणि इतिहासप्रेमींना व पर्यटकांना आकर्षित करतात.","ausa.jpg","औसा"],
    ["उदगीर किल्ला","उदगीर किल्ला उदगीर शहराच्या सीमेजवळ आहे आणि हा प्राचीन व सामरिकदृष्ट्या महत्त्वाचा किल्ला मानला जातो. किल्ल्यात भूमिगत पाण्याचे साठवण परिसर, गुप्त मार्ग व उभ्या भिंतींचे अवशेष आहेत. येथे १७६० मध्ये उदगीरचे युद्ध झाले होते ज्यात मराठ्यांनी निझामला पराभूत केले. इतिहास आणि वास्तुकलेचे अभ्यासक यासाठी या किल्ल्याकडे आकर्षित होतात.","udgir.jpg","उदगीर"],
    ["श्री सिद्धेश्वर मंदिर","लातूर शहरातील श्री सिद्धेश्वर मंदिर हे एक अत्यंत प्रसिद्ध आणि ऐतिहासिक मंदिर आहे. हे मंदिर भगवान शिवाच्या सिद्धेश्वर या रूपाला समर्पित आहे. मंदिर सुंदर तलावाच्या (सिद्धेश्वर तलाव) मध्यभागी बांधलेले असून त्याभोवती मनोहर परिसर आहे. दरवर्षी माघ महिन्यात येथे भव्य सिद्धेश्वर यात्रेचे आयोजन केले जाते, ज्यात हजारो भाविक दर्शनासाठी येतात. मंदिराचे वास्तुशिल्प अत्यंत आकर्षक असून रात्रीच्या वेळी मंदिराच्या प्रकाशामुळे तलावाचे दृश्य अधिक सुंदर दिसते. हे लातूर शहराचे एक मुख्य धार्मिक आणि पर्यटन स्थळ आहे.","sidd.jpg","लातूर"],
    ["हमालवाडी दर्गा","हमालवाडी दर्गा हा स्थानिक श्रद्धास्थळ असून येथे दरवर्षी उरूस व मोठे धार्मिक कार्यक्रम भरतात. दर्ग्याच्या परिसरात भक्तांची मोठी गर्दी असते आणि धार्मिक समारंभ मोठ्या उत्साहाने साजरे केले जातात. परिसरातील शांतता आणि स्थानिक लोकांच्या श्रद्धेच्या पारंपारिक रीतिरिवाजांमुळे हे ठिकाण सांस्कृतिक व धार्मिक दृष्टीने महत्त्वाचे आहे.","hamalwadi.jpg","लातूर"],
    ["गंज गोलाई","गंज गोलाई ही लातूर शहरातील एक प्रसिद्ध आणि ऐतिहासिक वास्तू आहे. ही शहराच्या मध्यभागी स्थित असून लातूरमधील सर्व प्रमुख रस्ते ह्या गोलाईतून विविध दिशांना जातात.गोलाईच्या मध्यभागी अंबाबाई देवीचे मंदिर आहे, जी लातूरची ग्रामदेवता मानली जाते. ही रचना निजामकालीन काळात बांधण्यात आली असून तिची रचना व वास्तुकला पारंपरिक आणि आकर्षक आहे.गोलाईभोवती अनेक दुकाने आहेत — कपडे, दागिने, किराणा सामान, इलेक्ट्रॉनिक्स आणि दैनंदिन गरजेच्या वस्तू येथे सहज मिळतात. त्यामुळे हे ठिकाण लातूरचे प्रमुख व्यापारी केंद्र म्हणून ओळखले जाते. गंज गोलाई ही केवळ बाजारपेठ नसून लातूरच्या संस्कृतीचे आणि ओळखीचे प्रतीक आहे..","ganjgolai.jpg","लातूर"],
    ["गोरखगड","गोरखगड हे डोंगररांगे आणि ट्रेकिंगसाठी प्रसिद्ध स्थळ आहे. येथे पायवाटी, नैसर्गिक दृश्ये व शिखरावरून विस्तृत भू-दृश्य दिसते. पर्वतारोहक व साहसी पर्यटनासाठी हे ठिकाण लोकप्रिय आहे; परिसरात स्थानिक पिकनिक स्थाने व मेहनतलब्ध वाटा आहेत.","gorakhgad.jpg","औसा"],
    ["चाकूर गार्डन","चाकूर गार्डन हे कौटुंबिक पिकनिक आणि विश्रांतीसाठी उत्तम जागा आहे. येथील सुसज्ज बाग, चालण्यासाठी मार्ग आणि तळे कुटुंबांसाठी आनंददायक वातावरण निर्माण करतात. स्थानिक लोक आणि भेट देणारे पर्यटक येथे सकाळी आणि संध्याकाळी भेट देतात आणि छोटे मुलांसाठी खेळण्याची सोयही उपलब्ध असते.","chakur.jpg","चाकूर"],
    ["शिवराय स्मारक","शिवराय स्मारक हे छत्रपती शिवाजी महाराज यांच्या गौरवाचे स्मरण करण्यासाठी उभे केलेले स्मारक आहे. येथे इतिहास, शौर्य आणि स्थानिक अभिमान यांची झलक बघायला मिळते. स्मारकाजवळ लोक भाविक दृष्टीने येतात आणि विविध कार्यक्रम येथे आयोजित केले जातात.","shivsmarak.jpg","लातूर"],
    ["अमृत सरोवर","अमृत सरोवर एक नजारेदार तलाव आहे जिथे बोटिंग आणि तलावाच्या काठी फिरणे यांचा आनंद घेतला जाऊ शकतो. परिसरात हरित झाडे आणि विश्रांतीची जागा उपलब्ध आहे ज्यामुळे हे कुटुंबांसाठी आणि छायाचित्रकारांसाठी आवडते. परिसर स्वच्छ ठेवण्यासाठी स्थानिक पातळीवर प्रयत्न केले जातात.","amrit.jpg","निलंगा"],
    ["श्री अष्टविनायक मंदिर","लातूरच्या शिवाजी नगर भागात असलेले श्री अष्टविनायक मंदिर हे भगवान गणेशाला समर्पित सुंदर व प्रसिद्ध मंदिर आहे. हे मंदिर १९८९ साली द्रविड शैलीत बांधले गेले असून, यामध्ये ४ फूट उंच संगमरवरी गणेशमूर्ती आणि भिंतींवर गणेशाच्या आठ रूपांच्या मूर्ती आहेत. प्रवेशद्वाराजवळ उंच शिवमूर्ती असून परिसरात उद्याने व फव्वारे आहेत. हे शांत, सुंदर आणि भक्तिमय ठिकाण असून मंगळवार, रविवार व उत्सवांच्या दिवशी येथे मोठ्या संख्येने भक्त येतात.","asht.jpg","लातूर"],
    ["नृसिंह मंदिर","नृसिंह मंदिर हे स्थानिक धार्मिक केंद्र आहे ज्यात वर्षभर श्रद्धाळू येतात. मंदिराची प्राचीन निर्मिती आणि सांस्कृतिक महत्व स्थानिक समुदायात आदराने साजरी केले जाते. येथे उत्सव आणि धार्मिक विधी मोठ्या हर्षोल्हासाने आयोजित केले जातात.","narsimha.jpg","लातूर"],
    ["रेणापूर किल्ला","रेणापूर किल्ला हा ऐतिहासिक अवशेष असून त्याच्या भिंती व दरवाजे अनेक शतके जपून ठेवून आले गेले आहेत. किल्ल्याच्या परिसरात प्राचीन बांधकामशास्त्राचे नमुने आणि स्थानिक इतिहासाशी संबंधित अनेक कथा आढळतात. इतिहासप्रेमी आणि शैक्षणिक अभ्यासकांसाठी हे महत्त्वाचे स्थळ आहे.","renapur.jpg","रेणापूर"],
    ["पोहारे तलाव","पोहारे तलाव हे सौंदर्यशील जलाशय आहे ज्याच्या भोवती लालित्यपूर्ण निसर्ग आहे. तलावाजवळ पिकनिकसाठी जागा, चालण्याचे मार्ग आणि फोटोसाठी उत्तम कोन उपलब्ध आहेत. सकाळच्या आणि संध्याकाळच्या वेळेत येथे शांतता आणि नैसर्गिक वातावरण अनुभवायला मिळते.","pohare.jpg","लातूर"],
    ["औसा गणपती मंदिर","औसा गणपती मंदिर ही प्राचीन देवळ असून येथे गणेशाची विशेष पूजा व उत्सव आयोजित केले जातात. मंदिराचा धार्मिक आणि सामाजिक दोन्ही दृष्टिकोनातून स्थानिकांचा मोठा सहभाग असतो. उत्सवांच्या दिवशी येथे विशेष कार्यक्रम आणि भक्तीय समारंभ भरतात.","ausa-ganpati.jpg","औसा"],
    ["बालाजी मंदिर","लातूरजवळील औसा येथे असलेले श्री केशव बालाजी मंदिर हे आंध्रप्रदेशातील तिरुमला मंदिराच्या धर्तीवर बांधलेले सुंदर व शांत मंदिर आहे. टेकड्यांनी वेढलेल्या या ठिकाणी बालाजी, गणेश, शिव, विठ्ठल-रुक्मिणी यांच्या मूर्ती आणि केशवानंद बापूंचे समाधीस्थान आहे. मंदिर सकाळी ६ ते रात्री ९ पर्यंत खुले असते आणि प्रत्येक शुक्रवारी विशेष महाप्रसाद दिला जातो. हे लातूरपासून सुमारे २० कि.मी. अंतरावरचे एक प्रसिद्ध धार्मिक स्थळ आहे..","Balaji.jpg","औसा"]
  ],

  "en":[
    ["Ausa Fort","Ausa Fort, also called the Bhuikot Fort, is located in the town of Ausa in Latur district. The fort is uniquely constructed below the surrounding ground level, which makes it less visible from afar and earned it the name 'Bhuikot'. It was originally built during the Bahmani period around 1469 and later used by successive regimes including the Nizamshahi and Mughals. The fort features a deep moat, substantial stone walls, and strong gateways; parts of its structure still remain and attract historians and tourists.","ausa.jpg","Ausa"],
    ["Udgir Fort","Udgir Fort is situated in Udgir town of Latur district and is considered an important strategic fort dating back to the medieval period. The complex contains underground water reservoirs, hidden passages and massive fortifications. The fort is historically notable for the Battle of Udgir (1760), in which the Marathas defeated the Nizam, and for its archaic architectural features which interest researchers and visitors.","udgir.jpg","Udgir"],
    ["Shri Siddheshwar Temple","The Shri Siddheshwar Temple in Latur is one of the most famous and historic temples in the region. It is dedicated to Lord Shiva, worshipped here as Siddheshwar. The temple is located at the center of the scenic Siddheshwar Lake, surrounded by serene natural beauty. Every year during the month of Magh, a grand fair known as the Siddheshwar Yatra is held, attracting thousands of devotees. The temple’s architecture is exquisite, and the illuminated view of the temple at night reflected in the lake is mesmerizing. It stands as a major religious and tourist attraction of Latur city","sidd.jpg","Latur"],
    ["Hamalwadi Dargah","Hamalwadi Dargah is a significant religious shrine attracting devotees from the surrounding region. The dargah hosts annual urs and other religious gatherings that draw large crowds. The site holds cultural and spiritual importance, with local traditions and ceremonies commonly observed by the community.","hamalwadi.jpg","Latur"],
    ["Ganj Golai","Ganj Golai is one of the most famous landmarks and the main attraction in the city of Latur, Maharashtra. It is located in the heart of the city and acts as the central point from which all major roads of Latur radiate outward in different directions.At the center of Ganj Golai is a beautiful circular building with a temple of Goddess Ambabai (the Gramdevi of Latur). The structure was designed during the Nizam period and showcases traditional architecture with a circular market surrounding the temple.Around the Golai, there are numerous shops selling clothes, jewelry, groceries, electronics, and other daily needs — making it a busy commercial hub. Ganj Golai is not only an important shopping area but also a symbol of Latur’s culture and heritage.","ganjgolai.jpg","Latur"],
    ["Gorakhgad","Gorakhgad is a hilly area popular for trekking and panoramic views. The terrain offers trails for hikers and vantage points that provide sweeping views of the surrounding countryside. It is favored by local adventure seekers and nature lovers seeking short treks and scenic photography spots.","gorakhgad.jpg","Ausa"],
    ["Chakur Garden","Chakur Garden is a family-friendly park with landscaped gardens, walking paths and water features. It is a preferred spot for picnics, morning walks and recreational outings for local residents and visiting families. The garden provides shaded areas and benches for relaxation and community gatherings.","chakur.jpg","Chakur"],
    ["Shivray Smarak","The Shivray Smarak is a memorial dedicated to Chhatrapati Shivaji Maharaj, commemorating his legacy and valor. The monument serves as a cultural landmark and a place for public ceremonies, offering visitors insight into regional history and the Maratha heritage.","shivsmarak.jpg","Latur"],
    ["Amrit Sarovar","Amrit Sarovar is a picturesque lake offering boating and peaceful lakeside views. Surrounded by greenery, the area is a calm retreat for families and photographers. Local authorities and communities often maintain the site for cleanliness and recreational activities.","amrit.jpg","Nilanga"],
    ["Ashtvinayak Temple","Shri Ashtavinayak Mandir in Latur is a beautiful and famous temple dedicated to Lord Ganesha, located in Shivaji Nagar. Built in 1989 in South Indian (Dravidian) style, the temple has a tall shikhara, a 4-foot marble idol of Lord Ganesha, and eight different forms of Ganesha around the walls. A tall Shiva statue stands at the entrance, and the surroundings include gardens and fountains. It is a peaceful and devotional place, visited by many devotees, especially on Tuesdays, Sundays, and during festivals..","asht.jpg","Latur"],
    ["Narsimha Temple","Narsimha Temple is a well-known local shrine dedicated to Lord Narsimha. The temple holds religious significance and hosts regular rituals and festivals that draw devotees from nearby areas. Its traditional architecture and spiritual atmosphere make it an important cultural site.","narsimha.jpg","Latur"],
    ["Renapur Fort","Renapur Fort is a historic fortification with remnants of old walls and gateways reflecting the region's past. The fort area showcases architectural styles and historical narratives associated with the local rulers, making it a place of interest for researchers and history enthusiasts.","renapur.jpg","Renapur"],
    ["Pohare Lake","Pohare Lake is a scenic water body surrounded by greenery and ideal for leisurely walks, picnics and nature photography. The lake attracts visitors during early morning and evening hours when the atmosphere is serene and wildlife is often visible.","pohare.jpg","Latur"],
    ["Ausa Ganpati Temple","Ausa Ganpati Temple is an ancient temple dedicated to Lord Ganesha and is a focal point for local religious celebrations. Devotees gather for special pujas and festivals, and the temple plays an active role in the community's spiritual life.","ausa-ganpati.jpg","Ausa"],
    ["Balaji Temple","Shri Keshav Balaji Temple, located near Ausa in Latur district, is a beautiful and peaceful temple built in the style of the famous Tirumala temple of Andhra Pradesh. Surrounded by small hills, it houses idols of Lord Balaji, Ganesha, Shiva, and Vitthal-Rukmini, along with the samadhi of Kesavanand Bapu. The temple is open daily from 6 AM to 9 PM, and a special mahaprasad is served every Friday. It is a popular spiritual destination around 20 km from Latur city..","Balaji.jpg","Ausa"]
  ]
};


let lang="mr";

function loadPlaces(){
let html="";
data[lang].forEach(p=>{
html+=`<div class="card" onclick="openModal('${p[0]}','${p[1]}')">
<img src="images/${p[2]}">
<div class="info"><h3>${p[0]}</h3><p>${p[3]}</p></div>
</div>`;
});
document.getElementById("places").innerHTML=html;
}

function toggleLang(){
lang=(lang==="mr")?"en":"mr";
document.getElementById("title").innerText=lang=="mr"?"जिल्हा परिषद लातूर":"Zilla Parishad Latur";
document.getElementById("subtitle").innerText=lang=="mr"?"डिजिटल सूचना व्यवस्थापन प्रणाली":"Digital Notice System";
document.getElementById("home").innerText=lang=="mr"?"मुख्यपृष्ठ":"Home";
document.getElementById("notice").innerText=lang=="mr"?"सूचना फलक":"Notice";
document.getElementById("about").innerText=lang=="mr"?"बद्दल":"About";
document.getElementById("contact").innerText=lang=="mr"?"संपर्क":"Contact";
document.getElementById("departments").innerText=lang=="mr"?"विभाग":"Departments";
document.getElementById("banner").innerText=lang=="mr"?"लातूर - पर्यटन स्थळे व माहिती":"Latur - Tourist Places";
document.getElementById("marq").innerText=lang=="mr"?"🎉 नवीन योजना उपलब्ध | डिजिटल बोर्ड लवकरच 🎉":"🎉 New schemes | Digital board soon 🎉";
loadPlaces();
}

function openModal(t,txt){
document.getElementById("mTitle").innerText=t;
document.getElementById("mText").innerText=txt;
document.getElementById("modal").style.display="flex";
}
function closeModal(){document.getElementById("modal").style.display="none";}

loadPlaces();
</script>
</body>
</html>