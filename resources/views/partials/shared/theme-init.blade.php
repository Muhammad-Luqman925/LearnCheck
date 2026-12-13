<script>
    (function () {
        try {
            var saved = localStorage.getItem('learncheck_theme');
            var mode = (saved === 'light' || saved === 'dark') ? saved : 'dark';
            if (mode === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            document.documentElement.dataset.theme = mode;
        } catch (e) {
            document.documentElement.classList.add('dark');
            document.documentElement.dataset.theme = 'dark';
        }

        window.getLearnCheckTheme = function () {
            return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        };

        window.setLearnCheckTheme = function (mode) {
            var next = mode === 'light' ? 'light' : 'dark';
            if (next === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            document.documentElement.dataset.theme = next;
            try {
                localStorage.setItem('learncheck_theme', next);
            } catch (e) {}
            window.dispatchEvent(new CustomEvent('learncheck-theme-changed', { detail: { theme: next } }));
        };

        window.toggleLearnCheckTheme = function () {
            var current = window.getLearnCheckTheme();
            window.setLearnCheckTheme(current === 'dark' ? 'light' : 'dark');
        };
    })();
</script>
