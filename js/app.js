// Подтверждение опасных действий: <form data-confirm="Текст вопроса">
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
        if (!window.confirm(form.dataset.confirm)) {
            ev.preventDefault();
        }
    });
});

// Предпросмотр выбранной картинки и проверка размера до отправки на сервер
var input = document.getElementById('photo-input');
var preview = document.getElementById('preview');
if (input && preview) {
    var MAX = 5 * 1024 * 1024;
    input.addEventListener('change', function () {
        var file = input.files[0];
        if (!file) {
            preview.hidden = true;
            return;
        }
        if (file.size > MAX) {
            alert('Файл больше 5 МБ. Выберите другой.');
            input.value = '';
            preview.hidden = true;
            return;
        }
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
    });
}
