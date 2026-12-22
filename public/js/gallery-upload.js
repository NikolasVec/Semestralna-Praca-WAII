
document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('gallery-upload-form');
    const status = document.getElementById('gallery-upload-status');

    if (!form || !status) {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"]');
    const fileInput = document.getElementById('photos');

    let uploading = false;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (uploading || !form.reportValidity()) {
            return;
        }

        const files = fileInput.files;

        // Kontrola poctu suborov
        if (files.length < 1 || files.length > 20) {
            status.textContent =
                'Vyber 1 az 20 fotografii.';
            return;
        }

        // Kontrola velkosti kazdej fotografie
        for (const file of files) {
            if (file.size > 10 * 1024 * 1024) {
                status.textContent =
                    'Kazda fotografia moze mat najviac 10 MB.';
                return;
            }
        }

        uploading = true;
        submitButton.disabled = true;
        status.textContent = 'Fotografie sa nahrávajú...';

        try {
            // FormData obsahuje rocnik aj vybrane fotografie
            const formData = new FormData(form);

            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(
                    'Nahravanie zlyhalo: HTTP ' + response.status
                );
            }

            const data = await response.json();

            if (!data.success) {
                throw new Error('Server nepotvrdil nahravanie.');
            }

            status.textContent = data.message;

            // Po uspesnom nahrati otvorime album
            if (data.redirect) {
                window.location.assign(data.redirect);
            }

        } catch (error) {
            console.error(error);

            status.textContent =
                'Nepodarilo sa nahrať fotografie. Skús to znova.';

        } finally {
            uploading = false;
            submitButton.disabled = false;
        }
    });
});
