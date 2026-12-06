import './bootstrap';

// Instant image file preview for admin upload inputs with data-preview-target
document.addEventListener('change', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.type !== 'file') return;

    const targetId = input.dataset.previewTarget;
    if (!targetId) return;

    const preview = document.getElementById(targetId);
    if (!preview || !input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        if (preview instanceof HTMLImageElement && typeof e.target?.result === 'string') {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
    };
    reader.readAsDataURL(input.files[0]);
});
