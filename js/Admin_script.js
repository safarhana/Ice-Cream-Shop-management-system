const userBtn = document.querySelector('#user-btn');
userBtn.addEventListener('click', function(){
  const userBox = document.querySelector('.profile-detail');
  userBox.classList.toggle('active');
  // Close sidebar if profile is opened
  document.querySelector('.sidebar').classList.remove('active');
});

const toggle = document.querySelector('.toggle-btn');
toggle.addEventListener('click', function(){
  const sidebar = document.querySelector('.sidebar');
  sidebar.classList.toggle('active');
  // Close profile if sidebar is opened
  document.querySelector('.profile-detail').classList.remove('active');
});

// Close everything when the user scrolls
window.onscroll = () => {
  document.querySelector('.profile-detail').classList.remove('active');
  // Only remove active on scroll if you want it to close automatically
}


