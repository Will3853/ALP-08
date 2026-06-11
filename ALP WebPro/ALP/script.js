
const addButton = document.getElementById("addButton");
const formContainer = document.getElementById("formContainer");

addButton.addEventListener("click", function () {
    formContainer.classList.remove("hidden");
});
closeButton.addEventListener("click", function () {
    formContainer.classList.add("hidden");
});