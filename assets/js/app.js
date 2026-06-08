(function () {
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var closeButton = document.querySelector('[data-sidebar-close]');

    function setSidebar(open) {
        document.body.classList.toggle('sidebar-open', open);
        if (toggle) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            setSidebar(!document.body.classList.contains('sidebar-open'));
        });
    }

    if (closeButton) {
        closeButton.addEventListener('click', function () {
            setSidebar(false);
        });
    }

    document.querySelectorAll('.side-nav a').forEach(function (link) {
        link.addEventListener('click', function () {
            setSidebar(false);
        });
    });

    var modal = document.getElementById('confirmModal');
    if (!modal) {
        return;
    }

    var message = document.getElementById('confirmMessage');
    var okButton = modal.querySelector('[data-confirm-ok]');
    var cancelButton = modal.querySelector('[data-confirm-cancel]');
    var pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            pendingForm = form;
            message.textContent = form.getAttribute('data-confirm') || 'Lanjutkan aksi ini?';
            modal.hidden = false;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            cancelButton.focus();
        });
    });

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        modal.hidden = true;
        pendingForm = null;
    }

    cancelButton.addEventListener('click', closeModal);

    okButton.addEventListener('click', function () {
        if (pendingForm) {
            var form = pendingForm;
            pendingForm = null;
            form.submit();
        }
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setSidebar(false);
        }

        if (event.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });
})();
