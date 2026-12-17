<dialog class="guide-dialog" id="workspace-guide" aria-labelledby="guide-title" data-auto="{{ $user->onboarding_completed_at ? 'false' : 'true' }}" data-complete="{{ route('onboarding.complete') }}" data-steps="{{ json_encode([
    ['target' => '#quick-url', 'title' => 'Paste a long address', 'copy' => 'We check where it goes before making it short.'],
    ['target' => '#quick-alias', 'title' => 'Name it, if you like', 'copy' => 'Type a key people will remember, such as your campaign name. Leave it empty for a random one.'],
    ['target' => '.dash-tabs', 'title' => 'Find everything here', 'copy' => 'Links and QR codes are saved in these two lists. Use the icons to copy, measure or delete.'],
    ['target' => '.workspace-filters > summary', 'title' => 'Narrow by date', 'copy' => 'Pick a preset or your own dates to see what you made and when.'],
]) }}">
    <div class="guide-spot" aria-hidden="true"></div>
    <div class="guide-pop">
        <small class="faint" data-guide-count></small>
        <h2 id="guide-title" data-guide-title></h2><p class="muted" data-guide-copy></p>
        <p class="error" data-guide-error hidden>We could not save that. Check your connection and try again.</p>
        <div class="row between"><button type="button" class="btn ghost sm" data-guide-skip>Skip</button><span class="row" style="--gap:8px"><button type="button" class="btn quiet sm" data-guide-back>Back</button><button type="button" class="btn sm" data-guide-next>Next</button></span></div>
    </div>
</dialog>
