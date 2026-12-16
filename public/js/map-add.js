
document.addEventListener('DOMContentLoaded', () => {

    const map = document.getElementById('checkpoint-map');
    const preview = document.getElementById('checkpoint-preview');

    const inputX = document.getElementById('position_x');
    const inputY = document.getElementById('position_y');

    const positionText = document.getElementById('selected-position');
    const saveButton = document.getElementById('save-checkpoint');

    if (!map || !preview) {
        return;
    }

    // Kliknutie na mapu
    map.addEventListener('click', (event) => {

        // Rozmery a poloha mapy
        const rect = map.getBoundingClientRect();

        // Pozicia kliknutia v percentach
        const x = ((event.clientX - rect.left) / rect.width) * 100;
        const y = ((event.clientY - rect.top) / rect.height) * 100;

        // Obmedzenie hodnot na rozsah 0 az 100
        const positionX = Math.max(0, Math.min(100, x));
        const positionY = Math.max(0, Math.min(100, y));

        // Ulozenie suradnic do formulara
        inputX.value = positionX.toFixed(2);
        inputY.value = positionY.toFixed(2);

        // Zobrazenie znacky na mape
        preview.style.left = positionX + '%';
        preview.style.top = positionY + '%';
        preview.hidden = false;

        // Informacia o vybratej pozicii
        positionText.textContent =
            `Vybraná poloha: X = ${positionX.toFixed(2)} %, ` +
            `Y = ${positionY.toFixed(2)} %`;

        // Povolenie ulozenia
        saveButton.disabled = false;
    });
});
