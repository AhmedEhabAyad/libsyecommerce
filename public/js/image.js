// input form file upload
let input = document.querySelectorAll("input[type='file']");
input.forEach((e, index) => {
    e.onchange = () => {
        if (e.files.length > 0) {
            let showImg = document.querySelectorAll(".imgView");
            let reader = new FileReader();
            reader.onload = (e) => {
                showImg[index].src = e.target.result;
                showImg[index].style.display = "block";
            };
            reader.readAsDataURL(e.files[0]);
        }
    };
});
