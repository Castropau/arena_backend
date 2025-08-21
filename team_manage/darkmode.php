<li class="darkmode" style="align-content:center">
    <button class="btn btn-link nav-link" onclick="toggleLightDarkMode()">
        <i id="sunIcon" class="fas fa-moon darkf" title="dark mode"></i>
        <i id="moonIcon" class="fas fa-sun d-none darkf" title="light mode"></i>
    </button>
</li>
<script>
//darkmode
function toggleLightDarkMode() {
    var body = document.body;
    var sunIcon = document.getElementById('sunIcon');
    var moonIcon = document.getElementById('moonIcon');
    const logoImage = document.getElementById('logo-dark');

    // Toggle dark mode class on body
    body.classList.toggle('dark-mode');

    // Toggle visibility of sun and moon icons
    sunIcon.classList.toggle('d-none');
    moonIcon.classList.toggle('d-none');

    // Save user preference in local storage
    var isDarkMode = body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', isDarkMode);

    // Update logo image source based on mode
    logoImage.src = isDarkMode ? '../amsw.png' : '../ams2.png';
}

// Check for user preference on page load
window.onload = function() {
    var isDarkMode = localStorage.getItem('darkMode') === 'true';
    var body = document.body;
    var sunIcon = document.getElementById('sunIcon');
    var moonIcon = document.getElementById('moonIcon');
    const logoImage = document.getElementById('logo-dark');

    // Set dark mode based on user preference
    if (isDarkMode) {
        body.classList.add('dark-mode');
        sunIcon.classList.add('d-none');
        moonIcon.classList.remove('d-none');
    }

    // Update logo image source based on mode
    logoImage.src = isDarkMode ? '../amsw.png' : '../ams2.png';
}


    

                    </script>