document.addEventListener('DOMContentLoaded', function () {
    var body = document.body;

    // Sidebar toggle (mobile: overlay, desktop: collapse)
    document.getElementById('sidebar-toggle').addEventListener('click', function () {
        if (window.innerWidth < 992) {
            body.classList.toggle('sidebar-open');
        } else {
            body.classList.toggle('sidebar-collapsed');
        }
    });
    document.getElementById('sidebar-backdrop').addEventListener('click', function () {
        body.classList.remove('sidebar-open');
    });

    // Auto-dismiss success alerts
    document.querySelectorAll('.auto-dismiss').forEach(function (el) {
        setTimeout(function () {
            bootstrap.Alert.getOrCreateInstance(el).close();
        }, 4000);
    });

    // Delete confirmation modal
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('deleteForm').action = btn.dataset.action;
            document.getElementById('deleteName').textContent = btn.dataset.name;
        });
    });

    // Live photo preview
    var photoInput = document.getElementById('photo');
    if (photoInput) {
        photoInput.addEventListener('change', function () {
            var file = photoInput.files[0];
            var preview = document.getElementById('photo-preview');
            if (!file) { preview.classList.add('d-none'); return; }
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            ['photo-current', 'photo-placeholder'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) el.classList.add('d-none');
            });
        });
    }

    // Live overall score in the employee form
        // Live overall score in the employee form
    var inputs = document.querySelectorAll('.indicator-input');
    if (inputs.length) {
        var valueEl = document.getElementById('overall-value');
        var barEl = document.getElementById('overall-bar');

        var update = function () {
            var product = 1;
            inputs.forEach(function (i) {
                var v = parseFloat(i.value);
                if (isNaN(v)) v = 0;
                product *= Math.min(100, Math.max(0, v));
            });
            var avg = product / 1000000;

            valueEl.textContent = avg.toFixed(1) + '%';
            barEl.style.width = avg + '%';
            barEl.className = 'progress-bar bg-' +
                (avg >= 65 ? 'success' : avg >= 40 ? 'primary' : avg >= 20 ? 'warning' : 'danger');
        };

        inputs.forEach(function (i) { i.addEventListener('input', update); });
        update();
    }
});
