<!DOCTYPE html>
<html lang="mr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>सूचना फलक / Notice Board</title>
<style>
body { margin:0;font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#fceabb,#f8b500,#00c9ff,#92fe9d,#ff9a9e);background-size:200% 200%;animation:gradientAnimation 15s ease infinite;color:#333;}
@keyframes gradientAnimation {0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}
header{background-color:#003566;color:white;text-align:center;padding:10px 20px;position:relative;}
.language-selector{position:absolute;top:10px;right:20px;}
.language-selector select{padding:5px;font-weight:bold;border-radius:5px;border:none;}
nav{background-color:#dc3545;padding:10px;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;}
nav a,.dropbtn{color:white;text-decoration:none;font-weight:bold;margin:0 10px;padding:8px 12px;border-radius:6px;background-color:transparent;transition:background 0.3s;border:none;cursor:pointer;}
nav a:hover,.dropbtn:hover{background-color:#c82333;}
.dropdown{position:relative;display:inline-block;}
.dropbtn{font-size:16px;padding:10px 16px;}
.dropdown-content{display:none;position:absolute;background-color:white;min-width:300px;box-shadow:0 8px 16px rgba(0,0,0,0.3);z-index:1;border-radius:6px;margin-top:8px;}
.dropdown-content a{color:#dc3545;padding:12px 20px;text-decoration:none;display:block;font-weight:bold;}
.dropdown-content a:hover{background-color:#f1f1f1;}
.dropdown:hover .dropdown-content{display:block;}
.scrolling-banner{width:100%;background:#ffe259;overflow:hidden;white-space:nowrap;box-shadow:inset 0 -1px 0 rgba(0,0,0,0.1);padding:10px 0;position:relative;}
.scrolling-text-inner{display:inline-block;padding-left:100%;animation:scrollText 20s linear infinite;font-weight:bold;color:#003566;font-size:1.1rem;}
@keyframes scrollText{from{transform:translateX(0%);}to{transform:translateX(-100%);}}
.hero{text-align:center;color:white;background:linear-gradient(to right,#00b4db,#0083b0);padding:20px;font-size:1.6rem;font-weight:bold;}
.notice-section{padding:30px;max-width:1000px;margin:auto;}
.notice-card{position:relative;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:5px;background:#f9f9f9;}
.notice-title{font-size:1.2rem;font-weight:bold;color:#000;}
.notice-dept{font-size:0.95rem;color:#777;margin-top:5px;}
.notice-date{font-size:0.85rem;color:#555;margin-top:10px;}
.add-notice-button{position:fixed;bottom:30px;right:30px;background-color:#003566;color:white;border:none;border-radius:50%;width:60px;height:60px;font-size:30px;cursor:pointer;box-shadow:0 4px 8px rgba(0,0,0,0.3);}
.notice-form-popup{display:none;position:fixed;bottom:100px;right:30px;background-color:white;padding:20px;box-shadow:0 4px 10px rgba(0,0,0,0.3);border-radius:10px;z-index:9999;}
.context-menu{position:absolute;display:none;background:white;border:1px solid #aaa;border-radius:5px;z-index:1000;box-shadow:0 2px 6px rgba(0,0,0,0.2);}
.context-menu button{display:block;width:100%;border:none;background:none;padding:8px 12px;text-align:left;cursor:pointer;}
.context-menu button:hover{background-color:#007bff;color:white;}

/* 🔐 Login Popup Style */
.login-popup {
  display: none;
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.4);
  z-index: 99999;
  text-align: center;
}
.login-popup input {
  width: 90%;
  padding: 10px;
  margin: 8px 0;
  border: 1px solid #aaa;
  border-radius: 5px;
}
.login-popup button {
  margin-top: 10px;
  padding: 8px 15px;
  border: none;
  border-radius: 5px;
  background-color: #003566;
  color: white;
  cursor: pointer;
}
.login-popup button:hover {
  background-color: #00509e;
}
</style>
</head>
<body>

<header>
<h1 id="header-title">सूचना फलक</h1>
<div class="language-selector">
<select id="languageSelect">
<option value="mr">मराठी</option>
<option value="en">English</option>
</select>
</div>
</header>

<nav>
<a href="index.php" class="nav-btn" id="nav-home">मुख्यपृष्ठ</a>
<a href="noticeboard.php" class="nav-btn" id="nav-notice-board">सूचना फलक</a>
<a href="contact.php" class="nav-btn" id="nav-contact">संपर्क</a>
<a href="about.php" class="nav-btn" id="nav-about">बद्दल</a>
 
    
<div class="dropdown">
<button class="dropbtn nav-btn" id="nav-dept">विभाग ▾</button>
<div class="dropdown-content">
<a href="health.php">आरोग्य विभाग / Health</a>
<a href="primary.php">प्राथमिक शिक्षण / Primary Education</a>
<a href="secondary.php">माध्यमिक शिक्षण / Secondary Education</a>
<a href="water.php">पाणीपुरवठा / Water Supply</a>
<a href="agriculture.php">कृषी विभाग / Agriculture</a>
<a href="rural.php">ग्रामविकास / Rural Development</a>
<a href="animal.php">पशुसंवर्धन / Animal Husbandry</a>
<a href="social.php">समाजकल्याण / Social Welfare</a>
<a href="women.php">महिला व बालकल्याण / Women & Child Welfare</a>
<a href="sanitation.php">स्वच्छता / Sanitation</a>
<a href="construction.php">बांधकाम / Construction</a>
<a href="finance.php">अर्थ / Finance</a>
<a href="drda.php">जिल्हा ग्रामीण विकास यंत्रणा / DRDA </a>
<a href="samanya.php">सामान्य प्रशासन / General Administration</a>
</div>
</div>
</nav>

<div class="scrolling-banner">
<div class="scrolling-text-inner" id="scrolling-text">
🔔 जिल्हा परिषद लातूर - नवीन योजना सुरू झाल्या आहेत | डिजिटल सूचना फलक लवकरच उपलब्ध होणार आहे | संपर्कासाठी हेल्पलाइन नंबर वापरा |
</div>
</div>

<div class="hero">
<div id="hero-text">जिल्हा परिषद लातूर - सर्व विभागांची सूचना</div>
</div>

<section class="notice-section" id="notice-list"></section>

<hr style="border-top:2px solid blue;margin-bottom:20px;"/>
<footer>
<div style="background-color:#003366;color:white;text-align:center;padding:10px;">
<span id="footer-text">© 2025 जिल्हा परिषद लातूर</span>
</div>
</footer>

<!-- 🟢 Add Notice Button -->
<button id="addBtn" class="add-notice-button">+</button>

<!-- 🟢 Notice Add Form -->
<div id="noticeForm" class="notice-form-popup">
<h3>Add Notice</h3>
<input type="text" id="title_mr" placeholder="Title (Marathi)"><br><br>
<input type="text" id="title_en" placeholder="Title (English)"><br><br>
<label for="department"><b>Department:</b></label>
<select name="department" id="department" required>
<option value="">Select Department</option>
<option value="General Administration">General Administration</option>
<option value="Education">Education</option>
<option value="Health">Health</option>
<option value="Agriculture">Agriculture</option>
<option value="Water Supply">Water Supply</option>
<option value="Rural Development">Rural Development</option>
<option value="Finance">Finance</option>
<option value="Social Welfare">Social Welfare</option>
<option value="Women & Child Development">Women & Child Development</option>
<option value="Animal Husbandry">Animal Husbandry</option>
</select>
<br><br>
<input type="date" id="date"><br><br>
<label for="pdf"><b>Attach PDF (optional):</b></label><br>
<input type="file" id="pdf" accept="application/pdf"><br><br>
<button onclick="saveNotice()">Save</button>
<button onclick="closeForm()">Cancel</button>
</div>

<!-- 🔐 Login Popup -->
<div id="loginPopup" class="login-popup">
  <h3>Officer Login</h3>
  <input type="text" id="loginUsername" placeholder="Username" /><br>
  <input type="password" id="loginPassword" placeholder="Password" /><br>
  <button onclick="checkLogin()">Login</button>
  <button onclick="closeLogin()">Cancel</button>
</div>

<script>
const noticeList=document.getElementById('notice-list');
const noticeForm=document.getElementById('noticeForm');
const titleMr=document.getElementById('title_mr');
const titleEn=document.getElementById('title_en');
const dept=document.getElementById('department');
const dateInput=document.getElementById('date');
const menu=document.createElement('div');
menu.className='context-menu';
document.body.appendChild(menu);
let currentNotice=null;

function fetchNotices(){
    fetch('admin/fetch_notices.php')
    .then(res=>res.json())
    .then(data=>{
        noticeList.innerHTML="";
        data.forEach(notice=>{
            const card=document.createElement('div');
            card.className='notice-card';
            card.dataset.id=notice.id;
            card.dataset.titleMr=notice.title_mr;
            card.dataset.titleEn=notice.title_en;
            card.dataset.dept=notice.department;
            card.dataset.date=notice.date;
            card.innerHTML=`<div class="notice-title">${notice.title_mr} / ${notice.title_en}</div>
                            <div class="notice-dept">विभाग / Department: ${notice.department}</div>
                            <div class="notice-date">तारीख / Date: ${notice.date}</div>
                            ${notice.pdf_path? "<a href='admin/"+notice.pdf_path+"' target='_blank' style='color:red;'>📄 View PDF</a>":""}`;
            noticeList.appendChild(card);
            card.addEventListener('contextmenu',e=>{
                e.preventDefault();
                currentNotice=card.dataset;
                menu.style.top=e.pageY+'px';
                menu.style.left=e.pageX+'px';
                menu.innerHTML=`<button id="editBtn">✏️ Edit</button><button id="deleteBtn">🗑️ Delete</button>`;
                menu.style.display='block';
            });
        });
    }).catch(err=>console.error(err));
}
fetchNotices();

document.addEventListener('click',()=>{menu.style.display='none';});

menu.addEventListener('click',e=>{
    if(!currentNotice) return;
    if(e.target.id==='editBtn'){
        noticeForm.setAttribute('data-edit-id',currentNotice.id);
        titleMr.value=currentNotice.titleMr;
        titleEn.value=currentNotice.titleEn;
        dept.value=currentNotice.dept;
        dateInput.value=currentNotice.date;
        noticeForm.style.display='block';
        menu.style.display='none';
    }else if(e.target.id==='deleteBtn'){
        if(confirm("Are you sure you want to delete this notice?")){
            fetch('admin/delete_notice.php',{
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:'id='+currentNotice.id
            }).then(res=>res.text())
            .then(data=>{
                if(data.trim()==='success'){alert('🗑️ Notice deleted!'); fetchNotices();}
                else{alert('❌ Failed to delete!'); console.log(data);}
            }).catch(err=>console.error(err));
            menu.style.display='none';
        }
    }
});

function openForm(){noticeForm.style.display='block';}
function closeForm(){noticeForm.style.display='none';titleMr.value='';titleEn.value='';dept.value='';dateInput.value='';noticeForm.removeAttribute('data-edit-id');}

function saveNotice(){
    const editId=noticeForm.getAttribute('data-edit-id');
    if(!titleMr.value||!titleEn.value||!dept.value||!dateInput.value){
        alert('Fill all fields!');
        return;
    }
    const formData=new FormData();
    formData.append('title_mr',titleMr.value);
    formData.append('title_en',titleEn.value);
    formData.append('department',dept.value);
    formData.append('date',dateInput.value);
    const pdfFile=document.getElementById('pdf').files[0];
    if(pdfFile){formData.append('pdf',pdfFile);}
    if(editId) formData.append('id',editId);
    const url=editId?'admin/update_notice.php':'admin/add_notice.php';
    fetch(url,{method:'POST',body:formData})
    .then(res=>res.text())
    .then(data=>{
        if(data.trim()==='success'){
            alert(editId?'✅ Notice updated!':'✅ Notice added!');
            closeForm();
            fetchNotices();
        }else{
            alert('❌ Failed!');
            console.log(data);
        }
    })
    .catch(err=>{alert('❌ Error!');console.error(err);});
}

// 🌐 Language Toggle
document.getElementById('languageSelect').addEventListener('change',function(){
    const lang=this.value;
    if(lang==='en'){
        document.getElementById('header-title').textContent='Notice Board';
        document.getElementById('nav-home').textContent='Home';
        document.getElementById('nav-notice-board').textContent='Notice Board';
        document.getElementById('nav-contact').textContent='Contact';
        document.getElementById('nav-about').textContent='About';
        document.getElementById('nav-dept').textContent='Departments ▾';
        document.getElementById('hero-text').textContent='Zilla Parishad Latur - Notices of All Departments';
        document.getElementById('scrolling-text').textContent='🔔 Zilla Parishad Latur - New Schemes Started | Digital Notice Board Coming Soon | Use Helpline for Assistance |';
        document.getElementById('footer-text').textContent='© 2025 Zilla Parishad Latur';
    } else {
        document.getElementById('header-title').textContent='सूचना फलक';
        document.getElementById('nav-home').textContent='मुख्यपृष्ठ';
        document.getElementById('nav-notice-board').textContent='सूचना फलक';
        document.getElementById('nav-contact').textContent='संपर्क';
        document.getElementById('nav-about').textContent='बद्दल';

       

        document.getElementById('nav-dept').textContent='विभाग ▾';
        document.getElementById('hero-text').textContent='जिल्हा परिषद लातूर - सर्व विभागांची सूचना';
        document.getElementById('scrolling-text').textContent='🔔 जिल्हा परिषद लातूर - नवीन योजना सुरू झाल्या आहेत | डिजिटल सूचना फलक लवकरच उपलब्ध होणार आहे | संपर्कासाठी हेल्पलाइन नंबर वापरा |';
        document.getElementById('footer-text').textContent='© 2025 जिल्हा परिषद लातूर';
    }
});


// 🔐 LOGIN SYSTEM
const ADMIN_USER = "zplatur";
const ADMIN_PASS = "zplatur@123";
let isLoggedIn = false;
const loginPopup = document.getElementById('loginPopup');
const addBtn = document.getElementById('addBtn');

addBtn.addEventListener('click', () => {
  if (!isLoggedIn) {
    loginPopup.style.display = 'block';
  } else {
    openForm();
  }
});

function closeLogin() {
  loginPopup.style.display = 'none';
  document.getElementById('loginUsername').value = '';
  document.getElementById('loginPassword').value = '';
}

function checkLogin() {
  const user = document.getElementById('loginUsername').value;
  const pass = document.getElementById('loginPassword').value;
  if (user === ADMIN_USER && pass === ADMIN_PASS) {
    alert('✅ Login Successful!');
    isLoggedIn = true;
    closeLogin();
    openForm();
  } else {
    alert('❌ Invalid Username or Password!');
  }
}
</script>
</body>
</html>
