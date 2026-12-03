(() => {
"use strict";
const K={users:"physioassist_users_v1",profile:"physioassist_profile_v1",bookings:"physioassist_bookings_v1",current:"physioassist_current",remember:"physioassist_remembered_email"};
const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>Array.from(r.querySelectorAll(s));
const read=(k,d)=>{try{return JSON.parse(localStorage.getItem(k))??d}catch{return d}};
const write=(k,v)=>localStorage.setItem(k,JSON.stringify(v));
const current=()=>{try{return JSON.parse(sessionStorage.getItem(K.current))||JSON.parse(localStorage.getItem(K.current))||null}catch{return null}};
const emailNorm=s=>String(s||"").trim().toLowerCase();
const validEmail=s=>/^[^\s@]+@(student\.)?utem\.edu\.my$/i.test(s);
const esc=s=>String(s??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const fmtDate=d=>new Intl.DateTimeFormat("en-MY",{day:"2-digit",month:"short",year:"numeric"}).format(new Date(d+"T12:00:00"));
const today=()=>{const d=new Date();return [d.getFullYear(),String(d.getMonth()+1).padStart(2,"0"),String(d.getDate()).padStart(2,"0")].join("-")};
function toast(msg){let el=$("#pa-toast");if(!el){el=document.createElement("div");el.id="pa-toast";el.className="fixed bottom-5 right-5 z-[99999] max-w-sm rounded-xl bg-[#142b45] text-white px-5 py-3 shadow-xl text-sm";document.body.append(el)}el.textContent=msg;el.classList.remove("hidden");clearTimeout(window.__paToastTimer);window.__paToastTimer=setTimeout(()=>el.classList.add("hidden"),3500)}
function go(file){location.href=file}
function setCurrent(user,remember){const safe={name:user.name,email:user.email,matric:user.matric,faculty:user.faculty,phone:user.phone||"",program:user.program||""};sessionStorage.removeItem(K.current);localStorage.removeItem(K.current);(remember?localStorage:sessionStorage).setItem(K.current,JSON.stringify(safe));write(K.profile,safe)}
function getBookings(){return read(K.bookings,[])}
function saveBookings(a){write(K.bookings,a)}
function seedBookings(user){
 let all=getBookings(); if(all.some(x=>emailNorm(x.email)===emailNorm(user.email)))return;
 const d=new Date(); const add=n=>{let x=new Date(d);x.setDate(x.getDate()+n);return [x.getFullYear(),String(x.getMonth()+1).padStart(2,"0"),String(x.getDate()).padStart(2,"0")].join("-")};
 const samples=[
 {id:"PA-"+Date.now().toString().slice(-6)+"1",service:"Sports Injury Rehabilitation",date:add(2),slot:"10:00 AM",therapist:"En. Khairul Nizam",status:"Approved",reason:"Initial physiotherapy assessment",notes:"",email:user.email},
 {id:"PA-"+Date.now().toString().slice(-6)+"2",service:"Posture & Movement Assessment",date:add(8),slot:"02:30 PM",therapist:"Pn. Siti Sarah",status:"Pending",reason:"Posture assessment",notes:"",email:user.email},
 {id:"PA-"+Date.now().toString().slice(-6)+"3",service:"Exercise Therapy",date:add(-10),slot:"09:00 AM",therapist:"En. Khairul Nizam",status:"Completed",reason:"Exercise therapy follow-up",notes:"",email:user.email},
 {id:"PA-"+Date.now().toString().slice(-6)+"4",service:"Musculoskeletal Physiotherapy",date:add(-18),slot:"11:30 AM",therapist:"En. Azlan",status:"Completed",reason:"Musculoskeletal assessment",notes:"",email:user.email}
 ];
 saveBookings([...all,...samples]);
}
function currentBookings(){const u=current();return getBookings().filter(x=>emailNorm(x.email)===emailNorm(u?.email))}
function setBookingsForUser(items){const u=current();const others=getBookings().filter(x=>emailNorm(x.email)!==emailNorm(u?.email));saveBookings([...others,...items])}
function showModal(title,body,actions=[]){
 let modal=$("#pa-modal");if(!modal){modal=document.createElement("div");modal.id="pa-modal";modal.className="fixed inset-0 z-[99998] hidden items-center justify-center bg-[#0b1d30]/60 p-4";modal.innerHTML='<div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden"><div class="flex items-center justify-between border-b px-6 py-4"><h2 id="pa-modal-title" class="text-lg font-bold text-[#142b45]"></h2><button type="button" id="pa-modal-close" class="rounded-lg px-3 py-1 text-xl text-slate-500 hover:bg-slate-100" aria-label="Close">×</button></div><div id="pa-modal-body" class="px-6 py-5 text-sm text-slate-700"></div><div id="pa-modal-actions" class="flex flex-wrap justify-end gap-2 border-t px-6 py-4"></div></div>';document.body.append(modal);$("#pa-modal-close",modal).onclick=()=>hideModal();modal.addEventListener("click",e=>{if(e.target===modal)hideModal()})}
 $("#pa-modal-title").textContent=title;$("#pa-modal-body").innerHTML=body;const box=$("#pa-modal-actions");box.innerHTML="";
 (actions.length?actions:[{label:"Close",className:"px-5 py-2 rounded-lg bg-[#142b45] text-white",fn:hideModal}]).forEach(a=>{const b=document.createElement("button");b.type="button";b.textContent=a.label;b.className=a.className||"px-5 py-2 rounded-lg bg-[#142b45] text-white";b.onclick=a.fn;box.append(b)});
 modal.classList.remove("hidden");modal.classList.add("flex");
}
function hideModal(){const m=$("#pa-modal");if(m){m.classList.add("hidden");m.classList.remove("flex")}}
function updateIdentity(){
 const u=current()||read(K.profile,null);if(!u)return;
 const name=u.name||"UTeM Student",mat=u.matric||"",faculty=u.faculty||"";
 // Replace fixed demo identity wherever it appears, without changing unrelated content.
 $$("body *").forEach(el=>{if(el.children.length===0){let t=el.textContent.trim();
  if(["Ahmad Danial bin Razak","Ahmad Danial","Danial","Naim Anwar","Naim","Shakthi"].includes(t))el.textContent=name;
  else if(t==="B032110045"||t==="B032110294")el.textContent=mat||t;
  else if(t==="FTMK"&&faculty)el.textContent=faculty.replace(/^Fakulti Teknologi Maklumat dan Komunikasi\s*\((.*?)\)$/i,"$1");
 }});
 const initials=name.split(/\s+/).filter(Boolean).slice(0,2).map(x=>x[0].toUpperCase()).join("");
 $$("div.rounded-full").forEach(el=>{if(["NA","AD"].includes(el.textContent.trim()))el.textContent=initials});
 const topName=$$("header span,header p").find(e=>/Ahmad Danial|Danial|Naim Anwar|Shakthi/.test(e.textContent));if(topName)topName.textContent=name;
 const matricLine=$$("header span").find(e=>/Matric No:/i.test(e.textContent));if(matricLine)matricLine.textContent=`Matric No: ${mat} • Faculty of ${faculty.replace(/^Fakulti Teknologi Maklumat dan Komunikasi\s*\((.*?)\)$/i,"$1")}`;
 const welcome=$$("h1").find(e=>/Welcome Back,/i.test(e.textContent));if(welcome)welcome.innerHTML=`Welcome Back, ${esc(name)}! 👋`;
 const profileForm=$("#profile-form");
 if(profileForm){const profileFields={fullName:name,studentId:mat,email:u.email,faculty:u.faculty,phone:u.phone||"",program:u.program||""};
  Object.entries(profileFields).forEach(([id,v])=>{const e=$("#"+id,profileForm);if(e&&v!==undefined&&document.activeElement!==e)e.value=v});}
 const bookingForm=$("form");if(/book\s*appointment/i.test(document.title)&&bookingForm){const fields=$$("input[type=text]",bookingForm);if(fields[0])fields[0].value=name;if(fields[1])fields[1].value=`${mat} | ${faculty.replace(/^Fakulti Teknologi Maklumat dan Komunikasi\s*\((.*?)\)$/i,"$1")}`;}
}
function initClock(){
 const d=new Date();const label=new Intl.DateTimeFormat("en-MY",{weekday:"long",day:"numeric",month:"long",year:"numeric"}).format(d);
 const dateEl=$$("span").find(e=>/^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday),\s+\d{1,2}\s+\w+\s+\d{4}$/.test(e.textContent.trim()));
 if(dateEl)dateEl.textContent=label;
 const dateInput=$('input[type="date"]');if(dateInput){dateInput.min=today();if(!dateInput.value||dateInput.value<today())dateInput.value=today();}
}
function initLogin(){
 const form=$("#loginForm");if(!form)return;
 form.removeAttribute("onsubmit");
 const remembered=localStorage.getItem(K.remember);if(remembered){$("#studentId").value=remembered;$("#rememberMe").checked=true}
 const toggle=$("#toggle-password");if(toggle)toggle.addEventListener("click",()=>{const p=$("#password");if(p){p.type=p.type==="password"?"text":"password";toggle.textContent=p.type==="password"?"visibility":"visibility_off"}});
 form.addEventListener("submit",e=>{e.preventDefault();const credential=emailNorm($("#studentId")?.value),password=$("#password")?.value||"";const users=read(K.users,[]);
  const user=users.find(x=>(emailNorm(x.email)===credential||String(x.matric||"").toLowerCase()===credential)&&x.password===password);
  if(!user){toast("Account not found or password incorrect. Sign up first, or check your email/matric number.");return}
  const remember=!!$("#rememberMe")?.checked;if(remember)localStorage.setItem(K.remember,user.email);else localStorage.removeItem(K.remember);
  setCurrent(user,remember);seedBookings(user);toast("Login successful. Welcome to PHYSIO ASSIST!");setTimeout(()=>go("Studentdashboard.php"),250);
 });
 const signup=$$("a").find(a=>/sign up here/i.test(a.textContent));if(signup)signup.href="Signup.php";
 const forgot=$$("a").find(a=>/forgot password/i.test(a.textContent));if(forgot)forgot.addEventListener("click",e=>{e.preventDefault();showModal("Password assistance","For this demonstration, please create a new account if you have not registered yet. A real password reset requires verified email and a secure server.",[{label:"Close",fn:hideModal}])});
}
function initSignup(){
 const form=$("#signupForm");if(!form)return;
 form.addEventListener("submit",e=>{e.preventDefault();
  const name=$("#fullName")?.value.trim(),matric=$("#matric")?.value.trim(),faculty=$("#faculty")?.value.trim(),email=emailNorm($("#signupEmail")?.value),password=$("#signupPassword")?.value||"",confirm=$("#confirmPassword")?.value||"",msg=$("#signupMessage");
  const fail=t=>{if(msg){msg.textContent=t;msg.className="text-sm text-center text-red-600"}else toast(t)};
  if(!name||!matric||!faculty)return fail("Please complete your name, matric number and faculty.");
  if(!validEmail(email))return fail("Use your UTeM email address.");
  if(password.length<8)return fail("Password must contain at least 8 characters.");
  if(password!==confirm)return fail("Passwords do not match.");
  const users=read(K.users,[]);if(users.some(x=>emailNorm(x.email)===email||String(x.matric).toLowerCase()===matric.toLowerCase()))return fail("This email or matric number is already registered. Please log in.");
  const user={name,matric,faculty,email,password,phone:"",program:""};users.push(user);write(K.users,users);write(K.profile,user);
  if(msg){msg.textContent="Account created successfully! Redirecting to login…";msg.className="text-sm text-center text-green-700"}else toast("Account created.");
  setTimeout(()=>go("Loginpage.php"),700);
 });
}
function initBooking(){
 const form=$("form");if(!form||!/book\s*appointment/i.test(document.title))return;
 const u=current();if(!u)return;
 const date=$('input[type="date"]',form);if(date){date.min=today();if(!date.value||date.value<today())date.value=today();}
 const reason=$("#appointment-reason");if(reason)reason.value="";
 const notes=$("#medical-history");if(notes)notes.value="";

 // Make the time-slot cards fully selectable and keep their visual state in sync.
 const slotInputs=$$('input[name="time_slot"]',form);
 const refreshTimeSlots=()=>{
  slotInputs.forEach(input=>{
   const card=input.closest("label");
   if(!card)return;
   const selected=input.checked;
   card.classList.toggle("bg-primary",selected);
   card.classList.toggle("text-white",selected);
   card.classList.toggle("border-2",selected);
   card.classList.toggle("border-primary",selected);
   card.classList.toggle("shadow-sm",selected);
   card.classList.toggle("bg-surface-container-lowest",!selected);
   card.classList.toggle("border-outline-variant",!selected);
   const title=card.querySelector("span.font-label-md");
   if(title){title.classList.toggle("text-white",selected);title.classList.toggle("text-secondary",!selected);}
   const status=card.querySelector("span.font-body-sm");
   if(status){
    status.textContent=selected?"Selected Slot":(status.dataset.availableText||status.textContent);
    status.classList.toggle("text-[#ffdf94]",selected);
    status.classList.toggle("font-medium",selected);
    status.classList.toggle("text-on-surface-variant",!selected);
    if(!status.dataset.availableText&&!selected)status.dataset.availableText=status.textContent;
   }
   card.setAttribute("aria-checked",selected?"true":"false");
  });
 };
 slotInputs.forEach(input=>{
  const card=input.closest("label");
  if(card){
   const status=card.querySelector("span.font-body-sm");
   if(status&&!status.dataset.availableText&&status.textContent.trim()!=="Selected Slot")status.dataset.availableText=status.textContent.trim();
   card.addEventListener("click",()=>{input.checked=true;input.dispatchEvent(new Event("change",{bubbles:true}));});
  }
  input.addEventListener("change",refreshTimeSlots);
 });
 refreshTimeSlots();
 form.removeAttribute("onsubmit");
 form.addEventListener("submit",e=>{e.preventDefault();const service=$("#service-selector")?.selectedOptions[0]?.textContent.trim()||"Physiotherapy",day=date?.value,slot=$('input[name="time_slot"]:checked',form)?.value,why=reason?.value.trim()||"";
  if(!day||day<today())return toast("Please choose today or a future date.");
  if(!slot)return toast("Please select an available time slot.");
  if(!why)return toast("Please enter the reason for your appointment.");
  const bookings=currentBookings();const duplicate=bookings.some(b=>b.date===day&&b.slot===slot&&b.status!=="Cancelled");
  if(duplicate)return toast("You already have an appointment at this date and time. Choose another slot.");
  const item={id:"PA-"+Date.now().toString().slice(-8),service,date:day,slot,reason:why,notes:notes?.value||"",status:"Pending",therapist:"To be assigned",email:u.email,createdAt:new Date().toISOString()};
  bookings.unshift(item);setBookingsForUser(bookings);showModal("Booking submitted",`Your request <strong>${esc(item.id)}</strong> for <strong>${esc(service)}</strong> on <strong>${fmtDate(day)}</strong> at <strong>${esc(slot)}</strong> has been saved with Pending status.`,[{label:"View My Appointments",className:"px-5 py-2 rounded-lg bg-[#142b45] text-white",fn:()=>go("Myappoinment.php")},{label:"Close",fn:hideModal}]);
  form.reset();if(date)date.value=today();
 });
 const cancel=$$("button",form).find(b=>/^cancel$/i.test(b.textContent.trim()));if(cancel)cancel.addEventListener("click",()=>{form.reset();if(date)date.value=today();toast("Booking form cleared.")});
}
function initProfile(){
 const form=$("#profile-form"),u=current();if(form&&u){
  const values={fullName:u.name,studentId:u.matric,email:u.email,faculty:u.faculty,phone:u.phone||"",program:u.program||""};
  Object.entries(values).forEach(([id,v])=>{const el=$("#"+id,form);if(el)el.value=v||""});
  ["fullName","phone","faculty","program"].forEach(id=>{const el=$("#"+id,form);if(el)el.readOnly=true});
  form.addEventListener("reset",()=>setTimeout(()=>updateIdentity(),0));
  form.addEventListener("submit",e=>{e.preventDefault();const updated={...u,name:$("#fullName",form)?.value.trim()||u.name,matric:u.matric,email:u.email,faculty:$("#faculty",form)?.value.trim()||u.faculty,phone:$("#phone",form)?.value.trim()||"",program:$("#program",form)?.value.trim()||""};
   const users=read(K.users,[]).map(x=>emailNorm(x.email)===emailNorm(u.email)?{...x,...updated}:x);write(K.users,users);write(K.profile,updated);setCurrent(updated,!!localStorage.getItem(K.current));["fullName","phone","faculty","program"].forEach(id=>{const el=$("#"+id,form);if(el)el.readOnly=true});updateIdentity();toast("Your profile has been updated.");
  });
  const edit=$("#toggle-edit-mode-btn");if(edit)edit.addEventListener("click",()=>{const editable=["fullName","phone","faculty","program"];const enable=editable.some(id=>$("#"+id,form)?.readOnly);editable.forEach(id=>{const el=$("#"+id,form);if(el){el.readOnly=!enable;el.classList.toggle("ring-2",enable);el.classList.toggle("ring-yellow-300",enable)}});edit.textContent=enable?"Done Editing":"edit Edit Profile";toast(enable?"You can now edit your profile. Save Changes when finished.":"Profile editing closed.")});
 }
 const pf=$("#password-form");if(pf&&u)pf.addEventListener("submit",e=>{e.preventDefault();const old=$("#currentPassword")?.value||"",next=$("#newPassword")?.value||"",confirm=$("#confirmPassword")?.value||"",users=read(K.users,[]),user=users.find(x=>emailNorm(x.email)===emailNorm(u.email));if(!user||user.password!==old)return toast("Current password is incorrect.");if(next.length<8)return toast("New password must contain at least 8 characters.");if(next!==confirm)return toast("New passwords do not match.");user.password=next;write(K.users,users);pf.reset();toast("Password updated successfully.")});
}
function initNav(){
 const labelOf=el=>{const spans=$$("span",el);return (spans.length?spans[spans.length-1].textContent:el.textContent).replace(/\s+/g," ").trim().toLowerCase()};
 const map={"student dashboard":"Studentdashboard.php","dashboard":"Studentdashboard.php","book appointment":"Bookappoinment.php","book new session":"Bookappoinment.php","book new appointment":"Bookappoinment.php","book this service":"Bookappoinment.php","book initial consultation":"Bookappoinment.php","my appointments":"Myappoinment.php","my profile":"Myprofile.php","services":"Servicepage.php","home":"Homepage.php","login":"Loginpage.php","sign up here":"Signup.php"};
 $$("a,button").forEach(el=>{const label=el.textContent.replace(/\s+/g," ").trim().toLowerCase();const key=Object.keys(map).find(k=>label===k||label.includes(k));if(key){if(el.tagName==="A"&&(!el.getAttribute("href")||el.getAttribute("href")==="#"))el.href=map[key];if(el.tagName==="BUTTON"&&!el.closest("form"))el.addEventListener("click",()=>go(map[key]));}});
 $$("a,button").filter(el=>/logout/i.test(el.textContent)).forEach(el=>{if(el.id==="confirm-logout-btn")return;el.addEventListener("click",e=>{e.preventDefault();showLogout()})});
 const confirm=$("#confirm-logout-btn");if(confirm)confirm.addEventListener("click",e=>{e.preventDefault();doLogout()});
 const close=$("#cancel-logout-btn"),x=$("#modal-close-icon");[close,x].filter(Boolean).forEach(b=>b.addEventListener("click",()=>{$("#logout-modal")?.classList.add("hidden");$("#logout-modal")?.classList.remove("flex")}));
 // support/settings and utility links
 $$("a,button").forEach(el=>{const t=labelOf(el);if(t==="support"||t==="help desk"||t==="read guidelines"||t==="contact us"||t==="call hotline"){el.addEventListener("click",e=>{e.preventDefault();showModal("PHYSIO ASSIST Support",'<p class="mb-3">Pusat Kesihatan UTeM – Physiotherapy Unit</p><p><strong>Clinic:</strong> Level 1, Rehabilitation Wing, Pusat Kesihatan UTeM, Durian Tunggal Campus</p><p class="mt-2"><strong>Phone:</strong> +60 6-270 2300</p><p class="mt-2"><strong>Opening hours:</strong> Monday–Friday, 8:00 AM–5:00 PM (demo information)</p>',[{label:"Close",fn:hideModal}])})}
  if(t==="settings"){el.addEventListener("click",e=>{e.preventDefault();const u=current()||{};showModal("Settings",`<div class="space-y-3"><p>Account: <strong>${esc(u.email||"Not signed in")}</strong></p><label class="flex items-center gap-2"><input id="pa-notify" type="checkbox" checked> Enable in-page notifications</label><label class="flex items-center gap-2"><input id="pa-compact" type="checkbox"> Compact display (demo preference)</label><p class="text-xs text-slate-500">Preferences are saved in this browser only.</p></div>`,[{label:"Save settings",className:"px-5 py-2 rounded-lg bg-[#f4c542] text-[#142b45] font-semibold",fn:()=>{localStorage.setItem("pa_notifications",$("#pa-notify").checked?"1":"0");localStorage.setItem("pa_compact",$("#pa-compact").checked?"1":"0");hideModal();toast("Settings saved.")}},{label:"Close",fn:hideModal}]);$("#pa-notify").checked=localStorage.getItem("pa_notifications")!=="0";$("#pa-compact").checked=localStorage.getItem("pa_compact")==="1"})}
  if(t==="privacy policy"||t==="terms of service"||t==="clinical directory"||t==="emergency contact"){el.addEventListener("click",e=>{e.preventDefault();showModal(t.replace(/\b\w/g,c=>c.toUpperCase()),`<p>${t==="emergency contact"?"For urgent medical emergencies, contact emergency services or attend the nearest emergency department.":t==="clinical directory"?"Contact Pusat Kesihatan UTeM for the current clinical directory.":"This student demonstration stores data only in this browser. It is not an official UTeM system."}</p>`)})}
 });
 $$("button").forEach(el=>{const t=el.textContent.toLowerCase();if(t.includes("notifications"))el.addEventListener("click",()=>showModal("Notifications",'<div class="space-y-3"><p class="rounded-lg bg-slate-50 p-3">Your PHYSIO ASSIST portal is up to date.</p><p class="rounded-lg bg-yellow-50 p-3">Check My Appointments for booking status and schedule changes.</p></div>'));if(t.trim()==="mail"||t.includes("inbox"))el.addEventListener("click",()=>showModal("Inbox","<p>You have no new messages. Appointment updates will appear here in this demonstration.</p>"));});
 $$("div.cursor-pointer").forEach(el=>{const t=el.textContent.toLowerCase();if(t.includes("read official circular")||t.includes("consultation guidelines"))el.addEventListener("click",()=>showModal("Clinical Announcement","<p>Please contact Pusat Kesihatan UTeM for the latest official circular and consultation guidelines. This prototype does not connect to the clinic's live announcement system.</p>"))});
 const mobile=$("#mobileMenuBtn");if(mobile)mobile.addEventListener("click",()=>{const side=$("aside");if(side){side.classList.toggle("hidden");side.classList.toggle("block")}});
}
function showLogout(){const modal=$("#logout-modal");if(modal){modal.classList.remove("hidden");modal.classList.add("flex")}else showModal("Log out?","Are you sure you want to log out of PHYSIO ASSIST?",[{label:"Cancel",fn:hideModal},{label:"Yes, Log Out",className:"px-5 py-2 rounded-lg bg-[#f4c542] text-[#142b45] font-semibold",fn:doLogout}])}
function doLogout(){sessionStorage.removeItem(K.current);localStorage.removeItem(K.current);go("Loginpage.php")}
function downloadCSV(rows){const csv=[["Appointment ID","Service","Date","Time","Therapist","Reason","Status"],...rows.map(x=>[x.id,x.service,x.date,x.slot,x.therapist,x.reason,x.status])].map(r=>r.map(v=>'"'+String(v??"").replace(/"/g,'""')+'"').join(",")).join("\r\n");const a=document.createElement("a");a.href=URL.createObjectURL(new Blob([csv],{type:"text/csv;charset=utf-8"}));a.download="physioassist-appointments.csv";a.click();setTimeout(()=>URL.revokeObjectURL(a.href),1000)}
function initAppointments(){
 if(!/my\s*appointments/i.test(document.title))return;
 const u=current();if(!u)return;
 const table=$("tbody");let active="All",query="";
 const counts={};
 function render(){
  const all=currentBookings();const filtered=all.filter(x=>(active==="All"||x.status.toLowerCase()===active.toLowerCase())&&(`${x.id} ${x.service} ${x.therapist} ${x.status}`.toLowerCase().includes(query)));
  if(table){table.innerHTML=filtered.map(x=>`<tr class="hover:bg-slate-50 border-b"><td class="py-4 px-4 font-semibold text-[#142b45]">${esc(x.id)}</td><td class="py-4 px-3"><strong>${esc(x.service)}</strong><div class="text-xs text-slate-500">Pusat Kesihatan UTeM</div></td><td class="py-4 px-3 whitespace-nowrap">${fmtDate(x.date)}<div class="text-xs text-slate-500">${esc(x.slot)}</div></td><td class="py-4 px-3">${esc(x.therapist||"To be assigned")}</td><td class="py-4 px-3"><span class="rounded-full px-3 py-1 text-xs ${x.status==="Approved"?"bg-green-100 text-green-800":x.status==="Pending"?"bg-yellow-100 text-yellow-900":x.status==="Cancelled"?"bg-red-100 text-red-700":"bg-slate-100 text-slate-600"}">${esc(x.status)}</span></td><td class="py-4 px-3 text-right whitespace-nowrap">${x.status==="Completed"?`<button data-action="details" data-id="${esc(x.id)}" class="px-3 py-1.5 rounded-lg border text-xs">View Summary</button>`:`<button data-action="details" data-id="${esc(x.id)}" class="px-3 py-1.5 rounded-lg border text-xs">View Details</button> <button data-action="cancel" data-id="${esc(x.id)}" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs">Cancel</button>`}</td></tr>`).join("")||'<tr><td colspan="6" class="p-8 text-center text-slate-500">No appointments match this filter.</td></tr>'}
  const count=all.reduce((a,x)=>(a[x.status]=(a[x.status]||0)+1,a),{});$$("button").forEach(b=>{const t=b.textContent.trim().toLowerCase();if(t.startsWith("all "))b.textContent=`All ${all.length}`;if(t.startsWith("pending "))b.textContent=`Pending ${count.Pending||0}`;if(t.startsWith("approved "))b.textContent=`Approved ${count.Approved||0}`;if(t.startsWith("completed "))b.textContent=`Completed ${count.Completed||0}`;if(t.startsWith("cancelled "))b.textContent=`Cancelled ${count.Cancelled||0}`});
  const stats=[["Total Bookings",all.length],["Approved",count.Approved||0],["Pending Review",count.Pending||0],["Completed",count.Completed||0]];
  stats.forEach(([label,value])=>{const el=$$("body *").find(e=>e.children.length===0&&e.textContent.trim().toLowerCase()===label.toLowerCase());const card=el?.parentElement?.parentElement;if(card){const n=$$("span",card).find(x=>/^\d+$/.test(x.textContent.trim()));if(n)n.textContent=String(value);}});

 }
 const search=$('input[placeholder*="Search by Appointment"]');if(search)search.addEventListener("input",()=>{query=search.value.toLowerCase();render()});
 $$("button").forEach(b=>{const t=b.textContent.replace(/\s+/g," ").trim().toLowerCase();if(["all 4","pending 1","approved 1","completed 2","cancelled 0"].some(x=>t.startsWith(x.split(" ")[0])))b.addEventListener("click",()=>{active=t.split(" ")[0].replace(/^all$/,"All");render()});
  if(t.includes("export record"))b.addEventListener("click",()=>downloadCSV(currentBookings()));
  if(t==="chevron_left"||t==="chevron_right"||t==="1")b.addEventListener("click",()=>toast("All available appointment records are shown on this page."));
  if(t==="filters"||t.includes("filter_list"))b.addEventListener("click",()=>showModal("Filter appointments",'<label class="block mb-2">Status<select id="pa-filter-status" class="w-full border rounded-lg p-2"><option>All</option><option>Pending</option><option>Approved</option><option>Completed</option><option>Cancelled</option></select></label><label class="block">From date<input id="pa-filter-date" type="date" class="w-full border rounded-lg p-2"></label>',[{label:"Apply filters",className:"px-5 py-2 rounded-lg bg-[#f4c542] font-semibold",fn:()=>{active=$("#pa-filter-status").value;const date=$("#pa-filter-date").value;query=(search?.value||"").toLowerCase();if(date){const old=currentBookings().filter(x=>x.date>=date&&(active==="All"||x.status===active));if(table)table.innerHTML=old.map(x=>`<tr><td class="p-3">${esc(x.id)}</td><td class="p-3">${esc(x.service)}</td><td class="p-3">${fmtDate(x.date)} ${esc(x.slot)}</td><td class="p-3">${esc(x.therapist)}</td><td class="p-3">${esc(x.status)}</td><td class="p-3"><button data-action="details" data-id="${esc(x.id)}">View Details</button></td></tr>`).join("")||'<tr><td colspan="6" class="p-6 text-center">No matching appointments.</td></tr>'}else render();hideModal()}},{label:"Close",fn:hideModal}]));
 });
 if(table)table.addEventListener("click",e=>{const b=e.target.closest("button[data-action]");if(!b)return;const item=currentBookings().find(x=>x.id===b.dataset.id);if(!item)return;
  if(b.dataset.action==="details"){showModal(item.status==="Completed"?"Appointment Summary":"Appointment Details",`<div class="space-y-2"><p><strong>Appointment ID:</strong> ${esc(item.id)}</p><p><strong>Service:</strong> ${esc(item.service)}</p><p><strong>Date:</strong> ${fmtDate(item.date)}</p><p><strong>Time:</strong> ${esc(item.slot)}</p><p><strong>Physiotherapist:</strong> ${esc(item.therapist||"To be assigned")}</p><p><strong>Status:</strong> ${esc(item.status)}</p><p><strong>Reason:</strong> ${esc(item.reason)}</p><p><strong>Notes:</strong> ${esc(item.notes||"None")}</p></div>`,[{label:"Close",fn:hideModal},{label:"Reschedule",className:"px-5 py-2 rounded-lg bg-[#f4c542] text-[#142b45] font-semibold",fn:()=>reschedule(item)}])}
  if(b.dataset.action==="cancel"){showModal("Cancel appointment?",`Are you sure you want to cancel <strong>${esc(item.id)}</strong>?`,[{label:"Keep appointment",fn:hideModal},{label:"Confirm cancellation",className:"px-5 py-2 rounded-lg bg-red-600 text-white",fn:()=>{item.status="Cancelled";setBookingsForUser(currentBookings().map(x=>x.id===item.id?item:x));hideModal();render();toast("Appointment cancelled.")}}])}
 });
 render();
}
function reschedule(item){
 const body=`<div class="space-y-3"><p>Choose a new date and time for <strong>${esc(item.id)}</strong>.</p><label class="block">New date<input id="pa-new-date" type="date" min="${today()}" value="${today()}" class="mt-1 w-full border rounded-lg p-2"></label><label class="block">New time<select id="pa-new-time" class="mt-1 w-full border rounded-lg p-2">${["09:00 AM","10:00 AM","11:30 AM","02:30 PM","03:30 PM"].map(x=>`<option>${x}</option>`).join("")}</select></label></div>`;
 showModal("Reschedule appointment",body,[{label:"Save new schedule",className:"px-5 py-2 rounded-lg bg-[#f4c542] text-[#142b45] font-semibold",fn:()=>{const date=$("#pa-new-date").value,slot=$("#pa-new-time").value;if(!date||date<today())return toast("Choose a valid future date.");const all=currentBookings();if(all.some(x=>x.id!==item.id&&x.date===date&&x.slot===slot&&x.status!=="Cancelled"))return toast("That time is already booked. Choose another slot.");item.date=date;item.slot=slot;item.status="Pending";setBookingsForUser(all.map(x=>x.id===item.id?item:x));hideModal();location.reload() }},{label:"Cancel",fn:hideModal}]);
}

function updateDashboardMetrics(){
 if(!/student\s*dashboard/i.test(document.title))return;
 const all=currentBookings(),upcoming=all.filter(x=>["Pending","Approved"].includes(x.status)&&x.date>=today()).sort((a,b)=>a.date.localeCompare(b.date));
 const completed=all.filter(x=>x.status==="Completed").length;
 const setMetric=(label,value,sub)=>{const node=$$("span").find(e=>e.textContent.trim()===label);if(!node)return;const card=node.closest("div")?.parentElement;if(!card)return;const number=$$("span",card).find(e=>/^\d+$/.test(e.textContent.trim()));if(number)number.textContent=String(value);if(sub){const note=$$("span",card).find(e=>/Scheduled for|Since August|Attendance Rate/.test(e.textContent));if(note)note.textContent=sub;}};
 setMetric("Total Appointments",all.length,`For ${all.length} recorded sessions`);
 setMetric("Upcoming Appointments",upcoming.length,upcoming.length?`Next: ${fmtDate(upcoming[0].date)}`:"No upcoming sessions");
 setMetric("Completed Appointments",completed,`${all.length?Math.round(completed/all.length*100):0}% Completion Rate`);
 if(upcoming.length){const item=upcoming[0],heading=$$("h2").find(e=>e.textContent.includes("Upcoming Appointment Details")),area=heading?.closest("section");
  if(area){const card=area.querySelector("h3");if(card)card.textContent=item.service;const dateLabel=$$("span",area).find(e=>e.textContent.trim()==="Scheduled Date");if(dateLabel){const block=dateLabel.parentElement;const spans=$$("span",block);if(spans[1])spans[1].textContent=fmtDate(item.date);if(spans[2])spans[2].textContent=`Time: ${item.slot} (45 Mins)`;}
   const therapistLabel=$$("span",area).find(e=>e.textContent.trim()==="Physiotherapist");if(therapistLabel){const spans=$$("span",therapistLabel.parentElement);if(spans[1])spans[1].textContent=item.therapist||"To be assigned";}
   const session=$$("span",area).find(e=>e.textContent.includes("Session ID:"));if(session)session.textContent=`Session ID: ${item.id}`;
  }
 }
}

function initDashboardActions(){
 if(!/student\s*dashboard/i.test(document.title))return;
 updateDashboardMetrics();
 $$("button").forEach(b=>{const t=b.textContent.replace(/\s+/g," ").trim().toLowerCase();if(t==="reschedule")b.addEventListener("click",()=>{const x=currentBookings().find(x=>x.status==="Approved"||x.status==="Pending");if(x)reschedule(x);else toast("There is no upcoming appointment to reschedule.")});if(t.includes("view details"))b.addEventListener("click",()=>{const x=currentBookings().find(x=>x.status==="Approved"||x.status==="Pending");if(x)showModal("Upcoming Appointment Details",`<p><strong>${esc(x.service)}</strong></p><p class="mt-2">${fmtDate(x.date)} at ${esc(x.slot)}</p><p class="mt-2">Status: ${esc(x.status)}</p><p class="mt-2">Physiotherapist: ${esc(x.therapist||"To be assigned")}</p><p class="mt-2">Reason: ${esc(x.reason)}</p>`,[{label:"Close",fn:hideModal},{label:"Reschedule",className:"px-5 py-2 rounded-lg bg-[#f4c542]",fn:()=>reschedule(x)}]);else toast("No upcoming appointment found.")})});
}
document.addEventListener("DOMContentLoaded",()=>{
 const protectedPage=/Studentdashboard|Bookappoinment|Myappoinment|Myprofile/i.test(location.pathname);
 if(protectedPage&&!current()){go("Loginpage.php");return}
 if(current())seedBookings(current());initLogin();initSignup();initClock();initNav();initProfile();initBooking();initAppointments();initDashboardActions();updateIdentity();
});
})();