// click the submit button and alert shown
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contact-form');
    const loadingOverlay = document.getElementById('loading');

    form.addEventListener('submit', (event) => {
        event.preventDefault(); // Prevent the default form submission

        loadingOverlay.style.display = 'flex'; // Show loading overlay

        // Simulate form submission delay
        setTimeout(() => {
            loadingOverlay.style.display = 'none'; // Hide loading overlay
            alert('Your message has been sent!');
            form.reset(); // Reset form fields
        }, 2000); // Simulated delay of 2 seconds
    });
});
//////////// from here the load method
document.getElementById('contactForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the default form submission behavior

    // Show the loading spinner when form is submitted
    showLoading();

    // Simulate a form submission delay
    setTimeout(() => {
        // Hide the loading spinner after submission is processed
        hideLoading();

        // Optionally, handle actual form submission logic here
        alert('Form submitted successfully!');
    }, 2000); // Adjust the duration as needed
});

// Function to show the loading spinner
function showLoading() {
    document.querySelector('.loading-overlay').style.display = 'flex';
}

// Function to hide the loading spinner
function hideLoading() {
    document.querySelector('.loading-overlay').style.display = 'none';
}
/////////////// to here is the load method
