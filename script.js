// 1. Show the current year in the footer
document.querySelectorAll('.year').forEach(function (year) {
  year.textContent = new Date().getFullYear();
});

// 2. Greet the visitor on the home page, based on the time of day
const greeting = document.querySelector('.hero .eyebrow');
if (greeting) {
  const hour = new Date().getHours();
  if (hour < 12) {
    greeting.textContent = "GOOD MORNING, I'M";
  } else if (hour < 18) {
    greeting.textContent = "GOOD AFTERNOON, I'M";
  } else {
    greeting.textContent = "GOOD EVENING, I'M";
  }
}

// 3. Create a dark mode button and add it to the menu
const nav = document.querySelector('.nav');
if (nav) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'theme-button';
  button.textContent = 'Dark mode';
  nav.appendChild(button);

  button.addEventListener('click', function () {
    const isDark = document.body.classList.toggle('dark');
    button.textContent = isDark ? 'Light mode' : 'Dark mode';
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
  });

  // Remember the choice on the next page
  if (localStorage.getItem('theme') === 'dark') {
    button.click();
  }
}

// 4. Count the characters typed in the contact message
const messageBox = document.querySelector('#message');
if (messageBox) {
  const counter = document.createElement('small');
  counter.textContent = '0 / 500 characters';
  messageBox.after(counter);

  messageBox.addEventListener('input', function () {
    counter.textContent = messageBox.value.length + ' / 500 characters';
  });
}

// 5. Click a hobby to highlight it
document.querySelectorAll('.hobbies span').forEach(function (hobby) {
  hobby.addEventListener('click', function () {
    hobby.classList.toggle('selected');
  });
});

// 6. Check the contact form before sending it
const contactForm = document.querySelector('#contact');

if (contactForm) {
  contactForm.noValidate = true;

  contactForm.addEventListener('submit', function (event) {
    const name = document.querySelector('#name').value.trim();
    const email = document.querySelector('#email').value.trim();
    const text = document.querySelector('#message').value.trim();
    const status = contactForm.querySelector('.message');

    let error = '';

    if (name.length < 2) {
      error = 'Please enter your name (at least 2 characters).';
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      error = 'Please enter a valid email, like you@example.com.';
    } else if (text.length < 10) {
      error = 'Your message must be at least 10 characters.';
    }

    if (error !== '') {
      event.preventDefault(); 
      status.textContent = error;
      status.style.color = '#dc2626';
    }
  });
}