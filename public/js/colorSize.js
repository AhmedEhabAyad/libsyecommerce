// show quantity input after select
let inputCheckbox = document.querySelectorAll("[type='checkbox']");
let quantity = document.querySelectorAll(".quantity");
inputCheckbox.forEach((e, i) => {
    e.onclick = () => {
        if (e.checked == true) {
            quantity[i].style.display = "block";
        } else {
            quantity[i].style.display = "none";
        }
    };
});
// show color after select
let selectInput = document.querySelector("select");
let options = document.querySelectorAll("option");
function colorSelect() {
    options.forEach((e) => {
        if (e.value === selectInput.value) {
            selectInput.style.backgroundColor = e.textContent;
        }
    });
}
selectInput.addEventListener("change", () => {
    colorSelect();
});
window.addEventListener("load", () => {
    colorSelect();
});
