{{-- Jump to any page or search, from the keyboard (Ctrl or ⌘ + K) or the search button. Filled in by workspace.js. --}}
<dialog class="dialog jump" id="jump" aria-label="Jump to a page or search" data-searches="{{ json_encode($isAdminArea
    ? [['Search links for', route('admin.links') . '?search='], ['Search users for', route('admin.users') . '?search=']]
    : [['Search your links for', route('dashboard') . '?tab=links&q=']]) }}" data-actions="{{ json_encode($isAdminArea
    ? [['Add a user', route('admin.users.create')], ['My workspace', route('dashboard')]]
    : [['Create a short link', route('dashboard') . '#quick-url'], ['Design a QR code', route('tools.qr-code')], ['Help and contact', route('contact')]]) }}">
    <div class="jump-field"><x-icon name="search"/><input type="text" id="jump-input" placeholder="Type a page, or something to search for" aria-label="Type a page, or something to search for" autocomplete="off" spellcheck="false" role="combobox" aria-expanded="true" aria-controls="jump-list"><form method="dialog"><button class="badge" aria-label="Close">Esc</button></form></div>
    <ul id="jump-list" role="listbox" aria-label="Results"></ul>
</dialog>
