const sections = document.querySelectorAll("section");
//memilih semua elemen section di lmn dan menyimpan ke variable section

function revealOnScroll() { 
  const triggerBottom = window.innerHeight * 0.85; 
  sections.forEach((sec) => { 
    const secTop = sec.getBoundingClientRect().top; //jarak atas elemen dari bagian atas layar.
    if (secTop < triggerBottom) { //Jika elemen sudah masuk area tampilan
      sec.classList.add("visible");
    }
  });
}

document.querySelectorAll('.slider').forEach(slider => { 
  const slides = slider.querySelector('.slides');
  const images = slides.querySelectorAll('img'); 
  const prev = slider.querySelector('.prev'); 
  const next = slider.querySelector('.next');
  let index = 0; //pcc gambar yg sdg ditampilkan dimulai dr 0

  function showSlide(i) {
    if (i >= images.length) index = 0; //jk indeks lebih besar dr jml gambar kembali ke gmbr pertama
    if (i < 0) index = images.length - 1; //jk indeks negatif kembali k gmbr terakhir
    slides.style.transform = `translateX(-${index * 100}%)`;
  }

  prev.addEventListener('click', () => { 
    index--;
    showSlide(index);
  });
  //mengurangi indeks, geser ke gambar sebelumnya

  next.addEventListener('click', () => {
    index++;
    showSlide(index);
  });
  //menambah indeks lanjut ke gambar slanjutnya

  // Auto-slide tiap 5 detik
  setInterval(() => {
    index++;
    showSlide(index);
  }, 5000);
});
//membuat gambar setiap 5 detik/5000milidetik bergeser otomatis


window.addEventListener("scroll", revealOnScroll);4
window.addEventListener("load", revealOnScroll);
