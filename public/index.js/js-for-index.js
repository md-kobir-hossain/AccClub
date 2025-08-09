
/* --------SCROLL CONTROLLER--------*/

document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.card');

  window.addEventListener('scroll', () => {
    let scrollPosition = window.scrollY + window.innerHeight;

    cards.forEach(card => {
      let cardPosition = card.getBoundingClientRect().top + window.scrollY;

      // When the card is in view, add the 'visible' class, otherwise 'hidden'
      if (scrollPosition > cardPosition + 100) {  // You can tweak the number 100 for early visibility
        card.classList.add('visible');
        card.classList.remove('hidden');
      } else {
        card.classList.add('hidden');
        card.classList.remove('visible');
      }
    });
  });
});

