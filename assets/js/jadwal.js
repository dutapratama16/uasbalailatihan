document.addEventListener('DOMContentLoaded', function () {
  const input = document.querySelector('#cari-jadwal');
  const list = document.querySelector('#jadwal-list');
  const noResult = document.querySelector('#jadwal-no-result');

  if (!input || !list || !noResult) {
    return;
  }

  const cards = Array.from(list.querySelectorAll('.training-card'));

  input.addEventListener('input', function () {
    const keyword = input.value.trim().toLowerCase();
    let visibleCards = 0;

    cards.forEach(function (card) {
      const cocok = card.dataset.search.includes(keyword);
      card.hidden = !cocok;
      if (cocok) {
        visibleCards += 1;
      }
    });

    noResult.hidden = visibleCards !== 0;
  });
});
