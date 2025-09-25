document.querySelectorAll('.nav a').forEach(a=>{
  a.addEventListener('click',e=>{
    e.preventDefault();
    document.querySelector(a.getAttribute('href')).scrollIntoView({behavior:'smooth'});
  });
});

// Smooth scroll en actieve link
const links = document.querySelectorAll('.nav a');
const sections = Array.from(links).map(a => document.querySelector(a.getAttribute('href')));

function setActiveLink() {
  let index = sections.length;
  while(--index && window.scrollY + 100 < sections[index].offsetTop) {}
  links.forEach(l => l.classList.remove('active'));
  links[index].classList.add('active');
}

setActiveLink();
window.addEventListener('scroll', setActiveLink);

links.forEach(a=>{
  a.addEventListener('click',e=>{
    e.preventDefault();
    document.querySelector(a.getAttribute('href')).scrollIntoView({behavior:'smooth'});
  });
});

