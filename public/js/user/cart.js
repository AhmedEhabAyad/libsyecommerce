let quantityDecrease = document.querySelectorAll(".quantity .decrease");
let quantityIncrease = document.querySelectorAll(".quantity .increase");
let input = document.querySelectorAll(".quantityInput");
let submit = document.querySelectorAll(".quantity [type='submit'");

window.onload = () => {
    input.forEach((e, i) => {
        if (e.value == 1) {
            quantityDecrease[i].classList.add("disable");
        } else if (e.value >= e.attributes.getNamedItem("max").value) {
            console.log(true);
            quantityIncrease[i].classList.add("disable");
        }
    });
};

quantityDecrease.forEach((e, i) => {
    e.onclick = (event) => {
        event.preventDefault();
        if (!e.classList.contains("disable")) {
            input[i].value--;
            submit[i].click();
        }
    };
});

quantityIncrease.forEach((e, i) => {
    e.onclick = (event) => {
        event.preventDefault();
        if (!e.classList.contains("disable")) {
            input[i].value++;
            submit[i].click();
        }
    };
});

// confirm delete all
let button = document.querySelector(".deleteAll");
let cancel = document.querySelector(".cancel");
let form = document.querySelector(".deleteAllForm");
button.onclick = () => {
    form.style.display = "block";
};
cancel.onclick = (e) => {
    e.preventDefault();
    form.style.display = "none";
};
