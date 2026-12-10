
function searchBookStudent(){
  const key = encodeURIComponent(document.getElementById('search').value);
fetch('../actions/search_book.php?key=' + key)
    .then(r=>r.text()).then(html=>document.getElementById('tableContainer').innerHTML = html);
}

function confirmDelete(url){
  if(confirm('Delete this item?')) window.location = url;
}


// main.js


const sentences = [
  "A library is not just books — it’s a gateway to imagination.",
  "Turn the page. Change your world.",
  "Every shelf holds a spark — every book, a journey.",
  "Books don’t just inform — they transform."
];

let index = 0;
const textElement = document.getElementById("carousel-text");

const animationType = "fade"; // change to "slide" if you want slide effect

function showSentence() {
  if (animationType === "fade") {
    textElement.classList.remove("show-fade");
    setTimeout(() => {
      textElement.textContent = sentences[index];
      textElement.classList.add("show-fade");
    }, 300);
  } else if (animationType === "slide") {
    textElement.classList.remove("show-slide");
    setTimeout(() => {
      textElement.textContent = sentences[index];
      textElement.classList.add("show-slide");
    }, 300);
  }
  index = (index + 1) % sentences.length;
}

setInterval(showSentence, 4000);
showSentence();