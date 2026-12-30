// Add the current year to each page footer.
document.querySelectorAll('.year').forEach(function (year) { year.textContent = new Date().getFullYear(); });

// Prepare a message in the visitor's default email app.
var contactForm = document.querySelector('#contact');
if (contactForm) {
  contactForm.addEventListener('submit', function (event) {
    event.preventDefault();
    var name = document.querySelector('#name').value.trim();
    var email = document.querySelector('#email').value.trim();
    var message = document.querySelector('#message').value.trim();
    var subject = encodeURIComponent('Portfolio message from ' + name);
    var body = encodeURIComponent(message + '\n\nFrom: ' + name + ' (' + email + ')');
    window.location.href = 'mailto:' + contactForm.dataset.email + '?subject=' + subject + '&body=' + body;
  });
}