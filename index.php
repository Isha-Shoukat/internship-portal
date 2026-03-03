<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>University Internship Registration Portal</title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',system-ui,sans-serif;background:linear-gradient(135deg,#0f172a,#1e3a5f);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem}
.card{background:#fff;border-radius:16px;box-shadow:0 25px 60px rgba(0,0,0,.35);width:100%;max-width:680px}
.card-header{background:linear-gradient(90deg,#1e40af,#0ea5e9);color:#fff;padding:2rem 2.5rem;border-radius:16px 16px 0 0}
.card-header h1{font-size:1.5rem;font-weight:700}
.card-body{padding:2rem 2.5rem}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem}
.form-grid .full{grid-column:1/-1}
.field{display:flex;flex-direction:column;gap:.35rem}
label{font-size:.82rem;font-weight:600;color:#374151}
label .req{color:#ef4444}
input,select{padding:.6rem .85rem;border:1.5px solid #d1d5db;border-radius:8px;font-size:.9rem;outline:none;background:#f9fafb;transition:border-color .2s}
input:focus,select:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.18);background:#fff}
input.valid{border-color:#22c55e} input.invalid{border-color:#ef4444}
.hint{font-size:.75rem;color:#6b7280}
.error-msg{font-size:.75rem;color:#ef4444;min-height:1rem;font-weight:500}
.strength-bar{height:5px;border-radius:4px;background:#e5e7eb;overflow:hidden;margin-top:.3rem}
.strength-fill{height:100%;width:0;border-radius:4px;transition:width .35s,background .35s}
.strength-label{font-size:.72rem;color:#6b7280;margin-top:.25rem}
.file-area{border:2px dashed #d1d5db;border-radius:8px;padding:1.2rem;text-align:center;position:relative;cursor:pointer}
.file-area:hover{border-color:#3b82f6;background:#f0f9ff}
.file-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;border:none}
.file-chosen{font-size:.8rem;color:#1d4ed8;margin-top:.4rem;font-weight:600}
.email-status{font-size:.75rem;font-weight:600;margin-top:.2rem}
.email-status.ok{color:#16a34a} .email-status.bad{color:#dc2626} .email-status.checking{color:#f59e0b}
.btn-submit{width:100%;padding:.85rem;background:linear-gradient(90deg,#1e40af,#0ea5e9);color:#fff;font-size:1rem;font-weight:700;border:none;border-radius:10px;cursor:pointer;margin-top:1.5rem}
.btn-submit:disabled{opacity:.55;cursor:not-allowed}
.alert{padding:.85rem 1rem;border-radius:8px;margin-bottom:1.2rem;font-size:.88rem;display:none}
.alert.success{background:#dcfce7;color:#166534;border:1px solid #86efac}
.alert.danger{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
.alert.show{display:block}
@media(max-width:600px){.form-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="card">
  <div class="card-header">
    <h1>🏫 Internship Registration Portal</h1>
    <p>Fill in all fields accurately. All data is validated before submission.</p>
  </div>
  <div class="card-body">
    <div id="alertBox" class="alert" role="alert"></div>
    <form id="regForm" novalidate enctype="multipart/form-data">
      <div class="form-grid">

        <div class="field">
          <label for="student_id">Student ID <span class="req">*</span></label>
          <input type="text" id="student_id" name="student_id" placeholder="FA21-BCS-001" maxlength="20">
          <span class="hint">Format: FA21-BCS-001</span>
          <span class="error-msg" id="err_student_id"></span>
        </div>

        <div class="field">
          <label for="full_name">Full Name <span class="req">*</span></label>
          <input type="text" id="full_name" name="full_name" placeholder="Muhammad Ali Khan" maxlength="100">
          <span class="error-msg" id="err_full_name"></span>
        </div>

        <div class="field full">
          <label for="email">Email Address <span class="req">*</span></label>
          <input type="email" id="email" name="email" placeholder="student@university.edu.pk" maxlength="191">
          <span class="email-status" id="emailStatus"></span>
          <span class="error-msg" id="err_email"></span>
        </div>

        <div class="field">
          <label for="password">Password <span class="req">*</span></label>
          <input type="password" id="password" name="password" maxlength="128">
          <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
          <div class="strength-label" id="strengthLabel"></div>
          <span class="error-msg" id="err_password"></span>
        </div>

        <div class="field">
          <label for="confirm_password">Confirm Password <span class="req">*</span></label>
          <input type="password" id="confirm_password" name="confirm_password" maxlength="128">
          <span class="error-msg" id="err_confirm_password"></span>
        </div>

        <div class="field">
          <label for="cnic">CNIC <span class="req">*</span></label>
          <input type="text" id="cnic" name="cnic" placeholder="12345-1234567-1" maxlength="15">
          <span class="hint">Format: 12345-1234567-1</span>
          <span class="error-msg" id="err_cnic"></span>
        </div>

        <div class="field">
          <label for="phone">Phone <span class="req">*</span></label>
          <input type="tel" id="phone" name="phone" placeholder="03001234567" maxlength="11">
          <span class="hint">Format: 03XXXXXXXXX</span>
          <span class="error-msg" id="err_phone"></span>
        </div>

        <div class="field">
          <label for="cgpa">CGPA <span class="req">*</span></label>
          <input type="number" id="cgpa" name="cgpa" placeholder="3.50" min="0" max="4" step="0.01">
          <span class="hint">Range: 0.00 – 4.00</span>
          <span class="error-msg" id="err_cgpa"></span>
        </div>

        <div class="field">
          <label for="department">Department <span class="req">*</span></label>
          <select id="department" name="department">
            <option value="">-- Select Department --</option>
            <option value="1">Computer Science</option>
            <option value="2">Software Engineering</option>
            <option value="3">Electrical Engineering</option>
            <option value="4">Mechanical Engineering</option>
            <option value="5">Business Administration</option>
            <option value="6">Data Science</option>
            <option value="7">Artificial Intelligence</option>
            <option value="8">Cyber Security</option>
          </select>
          <span class="error-msg" id="err_department"></span>
        </div>

        <div class="field full">
          <label>Resume (PDF only, max 2MB) <span class="req">*</span></label>
          <div class="file-area" id="fileArea">
            <input type="file" id="resume" name="resume" accept=".pdf,application/pdf">
            <div>📄 Click to upload or drag and drop</div>
            <div style="font-size:.75rem;color:#9ca3af">PDF files only • max 2 MB</div>
            <div class="file-chosen" id="fileChosen"></div>
          </div>
          <span class="error-msg" id="err_resume"></span>
        </div>

      </div>
      <button type="submit" class="btn-submit" id="submitBtn">🚀 Submit Registration</button>
    </form>
  </div>
</div>

<script>
"use strict";
const P={sid:/^[A-Z]{2}\d{2}-[A-Z]{3}-\d{3}$/,email:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,cnic:/^\d{5}-\d{7}-\d$/,phone:/^03\d{9}$/};
const $=id=>document.getElementById(id);
const ok=(el,eid)=>{el.classList.replace('invalid','valid')||el.classList.add('valid');$(eid).textContent=''};
const bad=(el,eid,m)=>{el.classList.replace('valid','invalid')||el.classList.add('invalid');$(eid).textContent=m};
const clr=(el,eid)=>{el.classList.remove('valid','invalid');$(eid).textContent=''};

const vSid=()=>{const v=$('student_id').value.trim();if(!v){bad($('student_id'),'err_student_id','Required');return false}if(!P.sid.test(v)){bad($('student_id'),'err_student_id','Format: FA21-BCS-001');return false}ok($('student_id'),'err_student_id');return true};
const vName=()=>{const v=$('full_name').value.trim();if(v.length<3){bad($('full_name'),'err_full_name','Min 3 characters required');return false}ok($('full_name'),'err_full_name');return true};
const vCnic=()=>{const v=$('cnic').value.trim();if(!P.cnic.test(v)){bad($('cnic'),'err_cnic','Format: 12345-1234567-1');return false}ok($('cnic'),'err_cnic');return true};
const vPhone=()=>{const v=$('phone').value.trim();if(!P.phone.test(v)){bad($('phone'),'err_phone','Format: 03XXXXXXXXX');return false}ok($('phone'),'err_phone');return true};
const vCgpa=()=>{const v=parseFloat($('cgpa').value);if(isNaN(v)||v<0||v>4){bad($('cgpa'),'err_cgpa','Must be 0.00 – 4.00');return false}ok($('cgpa'),'err_cgpa');return true};
const vDept=()=>{if(!$('department').value){bad($('department'),'err_department','Select a department');return false}ok($('department'),'err_department');return true};

function vPwd(){
  const p=$('password').value,f=$('strengthFill'),l=$('strengthLabel');
  if(!p){clr($('password'),'err_password');f.style.width='0';l.textContent='';return false}
  let s=0;if(p.length>=8)s++;if(p.length>=12)s++;if(/[A-Z]/.test(p))s++;if(/[a-z]/.test(p))s++;if(/\d/.test(p))s++;if(/[\W_]/.test(p))s++;
  f.style.width=Math.round(s/6*100)+'%';
  f.style.background=s<=2?'#ef4444':s<=4?'#f59e0b':'#22c55e';
  l.textContent='Strength: '+(s<=2?'Weak':s<=4?'Fair':'Strong');
  const valid=p.length>=8&&/[A-Z]/.test(p)&&/[a-z]/.test(p)&&/\d/.test(p)&&/[\W_]/.test(p);
  if(!valid){bad($('password'),'err_password','Need uppercase, lowercase, digit, special char (min 8)');return false}
  ok($('password'),'err_password');vConf();return true
}
function vConf(){const p=$('password').value,c=$('confirm_password').value;if(!c){clr($('confirm_password'),'err_confirm_password');return false}if(p!==c){bad($('confirm_password'),'err_confirm_password','Passwords do not match');return false}ok($('confirm_password'),'err_confirm_password');return true}
function vResume(){const f=$('resume').files[0];if(!f){bad($('resume'),'err_resume','Resume required');return false}if(!f.name.toLowerCase().endsWith('.pdf')){bad($('resume'),'err_resume','Only PDF accepted');return false}if(f.size>2097152){bad($('resume'),'err_resume','Must be under 2 MB');return false}ok($('resume'),'err_resume');return true}

// AJAX email check
let et=null;
function vEmail(){
  const v=$('email').value.trim(),st=$('emailStatus');
  clearTimeout(et);st.textContent='';st.className='email-status';
  if(!v){bad($('email'),'err_email','Email required');return false}
  if(!P.email.test(v)){bad($('email'),'err_email','Invalid email format');return false}
  ok($('email'),'err_email');
  st.textContent='Checking…';st.className='email-status checking';
  et=setTimeout(async()=>{
    try{const fd=new FormData();fd.append('email',v);const r=await fetch('check_email.php',{method:'POST',body:fd});const d=await r.json();
    if(d.available){st.textContent='✔ '+d.message;st.className='email-status ok'}
    else{st.textContent='✖ '+d.message;st.className='email-status bad';bad($('email'),'err_email',d.message)}}
    catch{st.textContent=''}
  },600);
  return true
}

$('student_id').addEventListener('blur',vSid);
$('full_name').addEventListener('blur',vName);
$('email').addEventListener('input',vEmail);
$('password').addEventListener('input',vPwd);
$('confirm_password').addEventListener('input',vConf);
$('cnic').addEventListener('blur',vCnic);
$('phone').addEventListener('blur',vPhone);
$('cgpa').addEventListener('blur',vCgpa);
$('department').addEventListener('change',vDept);
$('resume').addEventListener('change',function(){$('fileChosen').textContent=this.files[0]?.name||'';vResume()});

// Drag & drop
const fa=$('fileArea');
fa.addEventListener('dragover',e=>{e.preventDefault();fa.style.borderColor='#3b82f6'});
fa.addEventListener('dragleave',()=>fa.style.borderColor='');
fa.addEventListener('drop',e=>{e.preventDefault();fa.style.borderColor='';if(e.dataTransfer.files.length){$('resume').files=e.dataTransfer.files;$('fileChosen').textContent=e.dataTransfer.files[0].name;vResume()}});

$('regForm').addEventListener('submit',async function(e){
  e.preventDefault();
  if(![vSid(),vName(),vEmail(),vPwd(),vConf(),vCnic(),vPhone(),vCgpa(),vDept(),vResume()].every(Boolean)){
    showAlert('Fix highlighted errors before submitting.','danger');return
  }
  const btn=$('submitBtn');btn.disabled=true;btn.textContent='Submitting…';
  try{
    const r=await fetch('register.php',{method:'POST',body:new FormData(this)});
    const d=await r.json();
    if(d.success){showAlert(d.message,'success');this.reset();['strengthFill','strengthLabel','fileChosen','emailStatus'].forEach(id=>$(id)&&($(id).textContent=''||$(id).style&&($(id).style.width='0')));document.querySelectorAll('.valid,.invalid').forEach(el=>el.classList.remove('valid','invalid'))}
    else if(d.errors){Object.entries(d.errors).forEach(([f,m])=>{const el=document.getElementById(f);if(el)bad(el,'err_'+f,m)});showAlert('Correct errors below.','danger')}
    else showAlert(d.message||'Error occurred.','danger')
  }catch{showAlert('Network error. Try again.','danger')}
  finally{btn.disabled=false;btn.textContent='🚀 Submit Registration'}
});
function showAlert(msg,type){const b=$('alertBox');b.textContent=msg;b.className='alert '+type+' show';b.scrollIntoView({behavior:'smooth',block:'nearest'})}
</script>
</body>
</html>