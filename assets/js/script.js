document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('menuBtn'), sb = document.getElementById('sidebar');
    if (btn && sb) btn.addEventListener('click', function () { sb.classList.toggle('open'); });
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });
    document.querySelectorAll('.alert-success').forEach(function (a) {
        setTimeout(function () { a.style.opacity = '0'; setTimeout(function () { a.remove(); }, 400); }, 4000);
    });
});
