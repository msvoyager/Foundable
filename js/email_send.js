//keys
const EMAILJS_PUBLIC_KEY = "OTqFxkbjPdy-7N9_1";
const EMAILJS_SERVICE_ID = "service_rklgs2q";
const EMAILJS_TEMPLATE_ID = "template_hv1soqo";

//use EmailJS
emailjs.init({ publicKey: EMAILJS_PUBLIC_KEY });

//connect form
const contactForm = document.getElementById("contact-form");
const sendButton = contactForm.querySelector(".send");
const formStatus = document.getElementById("form-status");


function showStatus(message, isError) {
    formStatus.textContent = message;
    formStatus.style.color = isError ? "#d93025" : "#188038";
}

//send
contactForm.addEventListener("submit", function (event) {
    //stopping thep page reloading
    event.preventDefault();

    const originalButtonHTML = sendButton.innerHTML;
    sendButton.disabled = true;
    sendButton.textContent = "Sending...";
    showStatus("", false);

    emailjs
        .sendForm(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, contactForm)
        .then(function () {
            showStatus("Thank you! Your message has been sent.", false);
            contactForm.reset();
        })
        .catch(function (error) {
            console.error("EmailJS error:", error);
            showStatus("Sorry, something went wrong. Please try again.", true);
        })
        .finally(function () {
            sendButton.disabled = false;
            sendButton.innerHTML = originalButtonHTML;
        });
});