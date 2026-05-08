const openBtn = document.getElementById("open-captcha");
const modal = document.getElementById("captcha-modal");
const closeBtn = document.getElementById("close-captcha");
const form = document.getElementById("enroll-form");
const captchaBlock = document.getElementById("captcha-block");
const captchaPassed = document.getElementById("captcha_passed");
const socketsContainer = document.querySelector(".captcha-sockets");

// Color pool
const colors = ["GREEN", "RED", "BLUE", "YELLOW", "PURPLE"];
const colorMap = {
  GREEN: "green",
  RED: "red",
  BLUE: "blue",
  YELLOW: "gold",
  PURPLE: "purple"
};

// Utility: shuffle an array
function shuffle(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [array[i], array[j]] = [array[j], array[i]];
  }
  return array;
}

// --- Open modal ---
openBtn.addEventListener("click", () => {
  // Pick a correct answer
  const correctColor = colors[Math.floor(Math.random() * colors.length)];

  // Pick a different background color for block
  let bgColor = colors[Math.floor(Math.random() * colors.length)];
  while (bgColor === correctColor) {
    bgColor = colors[Math.floor(Math.random() * colors.length)];
  }
  captchaBlock.innerText = correctColor;
  captchaBlock.style.background = colorMap[bgColor];
  captchaBlock.style.color = "white";

  let wrongChoices = colors.filter(c => c !== correctColor);
  wrongChoices = shuffle(wrongChoices).slice(0, 2);
  const sockets = shuffle([correctColor, ...wrongChoices]);

  socketsContainer.innerHTML = "";
  sockets.forEach(color => {
    const div = document.createElement("div");
    div.classList.add("socket");
    div.innerText = color;
    div.style.background = colorMap[color]; 
    div.style.color = "white"; 

    socketsContainer.appendChild(div);

   
    div.addEventListener("dragover", e => e.preventDefault());
    div.addEventListener("drop", e => {
      e.preventDefault();
      const draggedText = e.dataTransfer.getData("text");
      if (draggedText === div.innerText) {
        captchaPassed.value = "1";
        modal.style.display = "none";
        form.submit();
      } else {
        alert("❌ Wrong socket! Try again.");
      }
    });
  });

  modal.style.display = "block";
});


closeBtn.addEventListener("click", () => {
  modal.style.display = "none";
});


captchaBlock.addEventListener("dragstart", e => {
  e.dataTransfer.setData("text", captchaBlock.innerText);
});
