let addInput = document.querySelector("[type='color']");
addInput.onchange = () => {
    addInput.style.background = addInput.value;
};
// success message
let success = document.querySelector(".successDiv");
if (success) {
    setTimeout(() => {
        success.remove();
    }, 1500);
}
