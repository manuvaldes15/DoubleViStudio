// ✅ Carrusel actualizado con control de clase .active

const nextDom = document.getElementById("next");
const prevDom = document.getElementById("prev");

const carruselDom = document.querySelector(".carrusel");
const lisItemDom = document.querySelector(".carrusel .lista");
const thumbnailDom = document.querySelector(".carrusel .thumbnail");

let timeRunning = 500;
let timeAutoNext = 17000;
let runTimeOut;
let runAutoRun = setTimeout(() => {
  nextDom.click();
}, timeAutoNext);

nextDom.onclick = () => {
  showSlider("next");
};

prevDom.onclick = () => {
  showSlider("prev");
};

function showSlider(type) {
  const items = lisItemDom.querySelectorAll(".item");
  const thumbs = thumbnailDom.querySelectorAll(".item");

  // quitar clase active de todos
  items.forEach((i) => i.classList.remove("active"));

  if (type === "next") {
    lisItemDom.appendChild(items[0]);
    thumbnailDom.appendChild(thumbs[0]);
  } else {
    lisItemDom.prepend(items[items.length - 1]);
    thumbnailDom.prepend(thumbs[thumbs.length - 1]);
  }

  // dar clase active al nuevo primero
  lisItemDom.querySelector(".item").classList.add("active");

  carruselDom.classList.add(type);

  clearTimeout(runTimeOut);
  runTimeOut = setTimeout(() => {
    carruselDom.classList.remove("next");
    carruselDom.classList.remove("prev");
  }, timeRunning);

  clearTimeout(runAutoRun);
  runAutoRun = setTimeout(() => {
    nextDom.click();
  }, timeAutoNext);
}

const precargar = [
  "../assets/media/laptop.webp",
  "../assets/media/teclado.webp",
  "../assets/media/mujer.webp",
];

precargar.forEach((src) => {
  const img = new Image();
  img.src = src;
});