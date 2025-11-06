
let users = [{role:'admin',email:'admin@alumni.com',password:'admin123',name:'Main Admin'}];
let currentUser = null;
let gallery = [];
let posts = [];
let events = [];
let isRegistering = false;

function showSection(id) {
  document.querySelectorAll('section').forEach(sec => sec.classList.add('hidden'));
  document.getElementById(id).classList.remove('hidden');
  // if (Id === 'alumniList') loadAlumni();

  if (id === 'gallery' && currentUser?.role === 'admin') {
    document.getElementById('galleryUpload').classList.remove('hidden');
  }

  if (id === 'alumniList')
    {
  const alumniOnly = users.filter(u => u.role === 'alumni');
  const cards = alumniOnly.map(a => `
    <div class="alumni-card">
      <h3>${a.name}</h3>
      <p><strong>Email:</strong> ${a.email}</p>
      <p><strong>Course:</strong> ${a.course}</p>
      <p><strong>Year of Passing:</strong> ${a.year}</p>
      <p><strong>Current Job:</strong> ${a.job}</p>
    </div>
  `).join('');
  document.getElementById('alumniCards').innerHTML = cards;
}

  if(id=='opportunities'){
    const list=document.getElementById('opportunityList');
    list.innerHTML=posts.map(post=>`<p><strong>${post.user} </strong>: ${post.content}</p>`).join('');
  }
  if (id === 'profile' && currentUser) {
    document.getElementById('profileName').value = currentUser.name;
    document.getElementById('profileEmail').value = currentUser.email;
  }
  if (id === 'events') renderEvents();


}

let isRegister = false;

function toggleForm() {
    isRegister = !isRegister;

    document.getElementById('formTitle').textContent = isRegister ? 'Register' : 'Login';
    document.getElementById('formAction').value = isRegister ? 'register' : 'login';

    // Show/hide fields
    document.getElementById('name').classList.toggle('hidden', !isRegister);
    document.getElementById('alumniExtraFields').classList.toggle('hidden', !isRegister);
}

function handleAuth() {
    const action = document.getElementById('formAction').value;

    const formData = new FormData();
    formData.append('action', action);
    formData.append('email', document.getElementById('email').value);
    formData.append('password', document.getElementById('password').value);

    // If register → also send these:
    if (action === 'register') {
        formData.append('name', document.getElementById('name').value);
        formData.append('role', document.getElementById('role').value);
        formData.append('course', document.getElementById('course').value);
        formData.append('year', document.getElementById('year').value);
        formData.append('job', document.getElementById('job').value);
    }

    fetch('register.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        console.log(data);
        if (data.status === 'ok') {
            document.getElementById('authMsg').textContent = 'Success!';
        } else {
            document.getElementById('authMsg').textContent = 'Error: ' + data.msg;
        }
    });
}





function addAdmin() {
  const email = document.getElementById('adminEmail').value;
  users.push({ role: 'admin', email, password: 'admin123', name: 'New Admin' });
  alert("Admin added!");
}

function addPhoto() {
  const file = document.getElementById('uploadPhoto').files[0];
  const url = URL.createObjectURL(file);
  gallery.push(url);
  document.getElementById('galleryImages').innerHTML += `<img src="${url}" alt="Gallery Photo">`;
}

function addEvent() {
  const title = document.getElementById('eventTitle').value;
  const date = document.getElementById('eventDate').value;

  if(title && date){
     events.push({ title, date });
  renderEvents();

  document.getElementById('eventTitle').value='';
  document.getElementById('eventDate').value='';
  alert("Event added successfully.");
 }else{
  alert("please fill in both fields.");
 }
 
}

function renderEvents() {

const list=document.getElementById('eventList');
list.innerHTML = events.map(e =>
  `<div class="event-item"><h4>${e.title}</h4>
  <p>Date: ${e.date}</p>
  </div>`
).join('');
}


function addPost() {
  const content = document.getElementById('jobPost').value;
  posts.push({ user: currentUser.name, content });
  posts.push(post);
  document.getElementById('postList').innerHTML +=`<p><strong>${post.user}</strong>: ${post.content}</p>`;

 
  document.getElementById('opportunityList').innerHTML +=`<p><strong>${post.user}</strong>: ${post.content}</p>`;

  document.getElementById('jobPost').value='';
}

function saveProfile() {
  currentUser.name = document.getElementById('profileName').value;
  currentUser.email = document.getElementById('profileEmail').value;
  alert("Profile updated");
}






