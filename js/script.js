(function () {
    const input = document.getElementById('imatge');
    const img   = document.getElementById('preview-img');
    const msg   = document.getElementById('preview-empty');

    function showMsg(text) {
        img.classList.add('hidden');
        msg.classList.remove('hidden');
        msg.textContent = text;
    }

    function updatePreview(url) {
        if (!url) {
            showMsg('Escriu una URL per veure la imatge');
            return;
        }
        img.classList.remove('hidden');
        msg.classList.add('hidden');
        img.src = url;
    }

    img.addEventListener('error', function () {
        showMsg('No s\'ha trobat la imatge');
    });

    img.addEventListener('load', function () {
        if (img.naturalWidth > 0) {
            img.classList.remove('hidden');
            msg.classList.add('hidden');
        }
    });

    let timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            updatePreview(input.value.trim());
        }, 400);
    });
})();