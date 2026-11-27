
document.getElementById("welcomeBtn").addEventListener("click", function() {
    alert("Welcome to Stay media! We are glad you are here.");
});


const menuBtn = document.getElementById("menuBtn");
const navMenu = document.getElementById("navMenu");

menuBtn.addEventListener("click", function() {
    navMenu.classList.toggle("active");
});



// BASIC FORM VALIDATION

document.getElementById("myForm").addEventListener("submit", function(event) {

    event.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;

    if (name === "" || email === "") {
        document.getElementById("message").innerHTML = "Please fill in all fields.";
    } else {
        document.getElementById("message").innerHTML = "Form submitted successfully!";
    }

});


// BUTTON THAT CHANGES WEBPAGE CONTENT

function changeContent() {
    document.getElementById("myText").innerHTML =
    "Hello this content has changed!";
}
