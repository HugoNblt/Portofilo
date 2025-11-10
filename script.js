const sections = document.querySelectorAll('article[id]');
const navLinks = document.querySelectorAll('nav a');

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        navLinks.forEach(link => {
          link.classList.toggle('active', link.getAttribute('href') === '#' + id);
        });
      }
    });
  },
  {
    root: null, // viewport
    threshold: 0.6 // 60% visible
  }
);

sections.forEach(section => {
  observer.observe(section);
});