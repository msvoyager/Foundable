
    const fileInput = document.getElementById('item_image');
    const previewBox = document.getElementById('image_preview');
    const previewImg = document.getElementById('preview_img');
    const previewName = document.getElementById('preview_name');
    const removeBtn = document.getElementById('remove_image');
    let objectUrl = null;

    fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];

        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        if (!file || !file.type.startsWith('image/')) {
            previewBox.hidden = true;
            previewImg.removeAttribute('src');
            return;
        }

        objectUrl = URL.createObjectURL(file);
        previewImg.src = objectUrl;
        previewName.textContent = file.name;
        previewBox.hidden = false;
    });

    removeBtn.addEventListener('click', () => {
        fileInput.value = '';
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
        previewImg.removeAttribute('src');
        previewBox.hidden = true;
    });
