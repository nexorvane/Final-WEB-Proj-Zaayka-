        </main>
    </div>
</div>
<script src="<?= url('assets/js/script.js') ?>?v=3"></script>
<script>
(function () {
    var side = document.getElementById('adminSide'), bd = document.getElementById('adminBackdrop'), b = document.getElementById('adminBurger');
    function set(o) { side.classList.toggle('open', o); bd.classList.toggle('show', o); }
    b.addEventListener('click', function () { set(!side.classList.contains('open')); });
    bd.addEventListener('click', function () { set(false); });
    // Live preview for image inputs
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var img = document.getElementById(inp.getAttribute('data-preview'));
            if (img && inp.files && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.style.display = 'block'; }
        });
    });
    // Table search (client side)
    document.querySelectorAll('[data-table-search]').forEach(function (inp) {
        var rows = document.querySelectorAll(inp.getAttribute('data-table-search') + ' tbody tr');
        inp.addEventListener('input', function () {
            var q = inp.value.toLowerCase();
            rows.forEach(function (r) { r.style.display = r.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none'; });
        });
    });
})();
</script>
</body>
</html>
