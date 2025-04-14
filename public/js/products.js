// delete confirm
let deleteButton = document.querySelectorAll(".deleteButton");
let deleteDiv = document.querySelectorAll(".deleteDiv");
let deleteCancelButton = document.querySelectorAll(".deleteDiv button");
deleteButton.forEach((e, i) => {
    e.onclick = () => {
        deleteDiv[i].style.display = "block";
    };
});
deleteCancelButton.forEach((e, i) => {
    e.onclick = () => {
        deleteDiv[i].style.display = "none";
    };
});
