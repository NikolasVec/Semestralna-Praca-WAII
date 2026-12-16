
document.addEventListener('DOMContentLoaded', () => {

    // Ziskame vsetky stanovistia na mape
    const checkpoints = document.querySelectorAll('.map-checkpoint');

    // Informacny panel
    const infoPanel = document.getElementById('checkpoint-info');
    const placeholder = document.getElementById('map-placeholder');
    const nameElement = document.getElementById('checkpoint-name');
    const descriptionElement = document.getElementById('checkpoint-description');

    // Obrazok a odkaz na Google Maps
    const imageElement = document.getElementById('checkpoint-image');
    const mapsLink = document.getElementById('checkpoint-google-maps')

// Administratorske ovladanie
    const editLink = document.getElementById('checkpoint-edit');
    const deleteIdInput = document.getElementById('checkpoint-delete-id');


    if (!infoPanel || !nameElement || !descriptionElement ||
        !imageElement || !mapsLink) {
        return;
    }

    // Kontrola bezpecnej URL adresy
    function isSafeUrl(url) {
        try {
            const parsedUrl = new URL(url, window.location.href);

            return parsedUrl.protocol === 'https:' ||
                parsedUrl.protocol === 'http:';
        } catch {
            return false;
        }
    }

    // Kliknutie na stanoviste
    checkpoints.forEach(checkpoint => {

        checkpoint.addEventListener('click', () => {

            const name = checkpoint.dataset.name || '';
            const description = checkpoint.dataset.description || '';
            const imageUrl = checkpoint.dataset.imageUrl || '';
            const googleMapsUrl = checkpoint.dataset.googleMapsUrl || '';

// ID vybraneho stanovista
            const checkpointId = checkpoint.dataset.id;

// Priprava odkazu na upravu
            if (editLink && checkpointId) {
                const baseUrl = editLink.dataset.url;

                const url = new URL(baseUrl, window.location.href);
                url.searchParams.set('id', checkpointId);

                editLink.href = url.toString();
                editLink.hidden = false;
            }

// Priprava ID na vymazanie
            if (deleteIdInput) {
                deleteIdInput.value = checkpointId || '';
            }

            // Nazov a popis
            nameElement.textContent = name;
            descriptionElement.textContent = description || 'Bez popisu';

            // Fotografia stanovista
            if (imageUrl && isSafeUrl(imageUrl)) {
                imageElement.src = imageUrl;
                imageElement.alt = 'Fotografia: ' + name;
                imageElement.hidden = false;
            } else {
                imageElement.hidden = true;
                imageElement.removeAttribute('src');
            }

            // Odkaz na Google Maps
            if (googleMapsUrl && isSafeUrl(googleMapsUrl)) {
                mapsLink.href = googleMapsUrl;
                mapsLink.hidden = false;
            } else {
                mapsLink.hidden = true;
                mapsLink.removeAttribute('href');
            }

            // Zobrazime informacie
            infoPanel.hidden = false

            if (placeholder) {
                placeholder.hidden = true;
            }
        });
    });
});
