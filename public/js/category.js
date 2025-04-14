// add active class to "addCategory"
let addButton = document.querySelector(".add");
let addDiv = document.querySelector(".addCategory");
addButton.onclick = () => {
    addDiv.classList.add("active");
};
// delete active class to "addCategory"
let closeButton = document.querySelector(".close");
closeButton.onclick = () => {
    addDiv.classList.remove("active");
};
// "delete category" add class
let deleteButton = document.querySelectorAll(".delete");
let deleteDiv = document.querySelectorAll(".deleteForm");
let cancel = document.querySelectorAll(".cancel");
deleteButton.forEach((el) => {
    el.onclick = () => {
        deleteDiv.forEach((ele) => {
            ele.querySelector("[name='id']").getAttribute("value") ===
            el.getAttribute("id")
                ? ele.classList.add("active")
                : ele.classList.remove("active");
        });
    };
});
// "delete category" remove class
cancel.forEach((e) => {
    e.onclick = (el) => {
        el.preventDefault();
        deleteDiv.forEach((ele) => {
            ele.querySelector("[name='id']").getAttribute("value") ===
            e.getAttribute("id")
                ? ele.classList.remove("active")
                : "";
        });
    };
});
