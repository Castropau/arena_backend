<span id="datetime" class=" ml-2 text-dark" style="font-family:'Montserrat', sans-serif; color: #fff; "></span>
<script>
function updateDateTime() {
    var now = new Date();
    var dateTimeElement = document.getElementById('datetime');
    var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric', hour12: true };
    var dateTimeString = now.toLocaleDateString('en-US', options);
    dateTimeElement.textContent = dateTimeString;
}

// Update date and time every second
setInterval(updateDateTime, 1000);
window.onload = function() {
    updateDateTime();
};
</script>