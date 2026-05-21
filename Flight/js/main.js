// Nav Bar

const toggleBtn = document.querySelector('.menu');
const toggleBtnIcon = toggleBtn.querySelector('i');
const dropDownMenu = document.querySelector('.dropdown-menu');

toggleBtn.onclick = function () {
  dropDownMenu.classList.toggle('open');
  const isOpen = dropDownMenu.classList.contains('open');
  toggleBtnIcon.classList.toggle('fa-bars', !isOpen);
  toggleBtnIcon.classList.toggle('fa-xmark', isOpen);
};

// Nav Bar Ends


// Automatic sliding for reviews
let currentIndex = 0;
const reviewsWrapper = document.getElementById('reviewsWrapper');
const totalReviews = document.querySelectorAll('.review').length;

function showReview(index) {
    reviewsWrapper.style.transform = `translateX(-${index * 100}%)`;
}

function nextReview() {
    currentIndex = (currentIndex + 1) % totalReviews;
    showReview(currentIndex);
}

// Automatic sliding every 5 seconds
setInterval(nextReview, 5000); // Change slide every 5 seconds