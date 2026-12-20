@php
    $formId = $formId ?? 'form-instrumen1';
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById(@json($formId));
        if (!form) return;

        function scrollToJumpTarget(id) {
            if (!id) return;
            var el = document.getElementById(id);
            if (!el) return;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.remove('perizinan-jump-flash');
            void el.offsetWidth;
            el.classList.add('perizinan-jump-flash');
            window.setTimeout(function () {
                el.classList.remove('perizinan-jump-flash');
            }, 1200);
        }

        form.querySelectorAll('a.instrumen4-jump-butir[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                var href = a.getAttribute('href') || '';
                scrollToJumpTarget(href.slice(1));
            });
        });

        if (location.hash && location.hash.length > 1) {
            var hid = location.hash.slice(1);
            if (document.getElementById(hid)) {
                window.setTimeout(function () {
                    scrollToJumpTarget(hid);
                }, 200);
            }
        }
    });
</script>
