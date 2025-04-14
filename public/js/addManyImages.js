// many images add
let button = document.querySelector(".addImg");
let imagesDiv = document.querySelector(".images");
let count = 1;
showImg();
deleteImg();
button.onclick = (e) => {
    e.preventDefault();
    let imgDiv = document.createElement("div");
    imgDiv.innerHTML = `
    <label for="image${count}">select</label>
    <input id="image${count}" type="file" name="images[]" placeholder="image"
    accept=".jpeg, .png, .jpg, .gif, .svg">
    <div class="previewPhoto">
    <img class="imgView" src="" alt="selected image" />
    <button class="deleteImg">delete</button>
    </div>
    `;
    imagesDiv.appendChild(imgDiv);
    count++;
    showImg();
    deleteImg();
};
// input form file upload
function showImg() {
    let input = document.querySelectorAll('input[type="file"]');
    input.forEach((e, index) => {
        e.onchange = (el) => {
            if (e.files.length > 0) {
                let showImg = document.querySelectorAll(".imgView");
                let ImgDiv = document.querySelectorAll(".previewPhoto");
                let imgLabel = document.querySelectorAll(".images label");
                let reader = new FileReader();
                reader.onload = (e) => {
                    showImg[index].src = e.target.result;
                    ImgDiv[index].style.display = "flex";
                    imgLabel[index].style.display = "none";
                };
                reader.readAsDataURL(e.files[0]);
            }
        };
    });
}
// delete image
function deleteImg() {
    let deleteButtons = document.querySelectorAll(".deleteImg");
    let inputs = document.querySelectorAll(".images > div");
    deleteButtons.forEach((e, index) => {
        e.onclick = (el) => {
            el.preventDefault();
            inputs[index].remove();
        };
    });
}
