{{-- Toast host + session-flash bridge. codex.js reads #cx-flash on load and
     fires a toast for each present message, so controllers can simply
     redirect()->with('success'|'error'|'info', '...'). --}}
<div id="cx-toasts"></div>
<div id="cx-flash"
     data-success="{{ session('success') }}"
     data-error="{{ session('error') }}"
     data-info="{{ session('info') }}"
     hidden></div>
