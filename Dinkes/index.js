const slides = document.querySelectorAll(".slides img");
const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");
const dotsContainer = document.querySelector(".dots");
let index = 0;
let autoSlide;

const toggle = document.getElementById("menu-toggle");
const navbar = document.getElementById("navbar");

toggle.addEventListener("click", () => {
  navbar.classList.toggle("active");
});

// Buat titik navigasi
slides.forEach((_, i) => {
  const dot = document.createElement("span");
  dot.classList.add("dot");
  if (i === 0) dot.classList.add("active");
  dot.addEventListener("click", () => goToSlide(i));
  dotsContainer.appendChild(dot);
});
const dots = document.querySelectorAll(".dot");

function showSlide(i) {
  slides.forEach((slide, idx) => {
    slide.classList.remove("active");
    dots[idx].classList.remove("active");
  });
  slides[i].classList.add("active");
  dots[i].classList.add("active");
}

function nextSlide() {
  index = (index + 1) % slides.length;
  showSlide(index);
}

function prevSlide() {
  index = (index - 1 + slides.length) % slides.length;
  showSlide(index);
}

function goToSlide(i) {
  index = i;
  showSlide(index);
}

function startAutoSlide() {
  autoSlide = setInterval(nextSlide, 5000);
}

function stopAutoSlide() {
  clearInterval(autoSlide);
}

nextBtn.addEventListener("click", () => {
  nextSlide();
  stopAutoSlide();
  startAutoSlide();
});
prevBtn.addEventListener("click", () => {
  prevSlide();
  stopAutoSlide();
  startAutoSlide();
});

startAutoSlide();

// ===== POPUP IKLAN =====
document.addEventListener("DOMContentLoaded", () => {
  const popup = document.getElementById("popup-iklan");

  if (!popup) return;

  // Tampilkan popup setelah 3 detik
  setTimeout(() => {
    popup.classList.add("show");
  }, 3000);

  // Fungsi untuk menutup popup dengan animasi keluar
  const closePopup = () => {
    popup.classList.add("hide");
    setTimeout(() => {
      popup.classList.remove("show", "hide");
      popup.style.display = "none";
    }, 500); // tunggu animasi keluar selesai
  };

  // Tutup jika klik tombol X
  popup.addEventListener("click", (e) => {
    if (e.target.classList.contains("close-popup")) {
      closePopup();
    }

    // Tutup jika klik di luar konten
    if (e.target === popup) {
      closePopup();
    }
  });
});

