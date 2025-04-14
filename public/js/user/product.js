// show product images
let img = document.querySelector(".productImage");
let prev = document.querySelector(".prev");
let next = document.querySelector(".next");
let lis = document.querySelectorAll(".img li");
let index = 0;
window.onload = () => {
    lis[0].className = "active";
    if (lis.length === 1) {
        next.style.display = "none";
    }
};
next.onclick = () => {
    lis[index].className = "";
    lis[++index].className = "active";
    if (index === 1) {
        prev.style.display = "block";
    }
    if (index === lis.length - 1) {
        next.style.display = "none";
    }
};
prev.onclick = () => {
    lis[index].className = "";
    lis[--index].className = "active";
    if (index === lis.length - 2) {
        next.style.display = "block";
    }
    if (index === 0) {
        prev.style.display = "none";
    }
};
// show sizes and select quantity
let color = document.querySelectorAll(".color");
let sizes = document.querySelectorAll(".sizes");
let size = document.querySelectorAll(".size");
let inputSize = document.querySelectorAll(".size [type='checkbox']");
let quantity = document.querySelectorAll(".quantity");
let submit = document.querySelectorAll(".add");
color.forEach((e, i) => {
    e.onclick = () => {
        sizes.forEach((e, index) => {
            e.classList.remove("active");
        });
        sizes[i].classList.add("active");
        size.forEach((el, index) => {
            el.onclick = () => {
                inputSize.forEach((e, i) => {
                    if (index !== i) {
                        e.checked = 0;
                    }
                });
                if (inputSize[index].checked == 1) {
                    quantSubmitFunc();
                    quantity[index].classList.add("active");
                    submit[index].classList.add("active");
                } else {
                    quantSubmitFunc();
                }
            };
        });
    };
});
function quantSubmitFunc() {
    quantity.forEach((ele) => {
        ele.classList.remove("active");
    });
    submit.forEach((ele) => {
        ele.classList.remove("active");
    });
}
