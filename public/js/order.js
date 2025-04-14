// show divs
let infoButton = document.querySelectorAll(".infoButton");
let infoDiv = document.querySelectorAll(".info");
let userButton = document.querySelectorAll(".userButton");
let userDiv = document.querySelectorAll(".user");
let checkButton = document.querySelectorAll(".deliveredButton");
let checkForm = document.querySelectorAll(".checkDelivered");
let infoCloseButton = document.querySelectorAll(".infoClose");
let userCloseButton = document.querySelectorAll(".userClose");
let checkCloseButton = document.querySelectorAll(".checkClose");

function showDiv(button, div) {
    button.forEach((e, i) => {
        e.addEventListener("click", () => {
            div[i].style.display = "block";
        });
    });
}
showDiv(infoButton, infoDiv);
showDiv(userButton, userDiv);
showDiv(checkButton, checkForm);
function hideDiv(button, div) {
    button.forEach((e, i) => {
        e.addEventListener("click", (el) => {
            el.preventDefault();
            div[i].style.display = "none";
        });
    });
}
hideDiv(infoCloseButton, infoDiv);
hideDiv(userCloseButton, userDiv);
hideDiv(checkCloseButton, checkForm);
