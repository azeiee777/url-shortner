<button type="button" class="workspace-guide-launch" id="workspace-guide-launch"><i class="fas fa-circle-question" aria-hidden="true"></i> Workspace guide</button>
<dialog id="workspace-guide" class="workspace-guide" aria-labelledby="workspace-guide-title" data-auto="{{ $user->onboarding_completed_at ? 'false' : 'true' }}" data-save-url="{{ route('onboarding.complete') }}">
    <div class="workspace-guide-highlight" aria-hidden="true"></div>
    <div class="workspace-guide-card" data-side="bottom">
    <div class="workspace-guide-top"><span>YOUR QUICK START</span><button type="button" data-guide-close aria-label="Close workspace guide">&times;</button></div>
    <p id="workspace-guide-step" class="workspace-guide-step" aria-live="polite"></p>
    <h2 id="workspace-guide-title" tabindex="-1"></h2><p id="workspace-guide-copy"></p>
    <div class="workspace-guide-progress" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <p id="workspace-guide-error" role="status" hidden>We couldn’t save your progress. You can close this guide and try again later.</p>
    <div class="workspace-guide-actions"><button type="button" data-guide-skip>Skip guide</button><div><button type="button" data-guide-back>Back</button><button type="button" data-guide-next>Next</button></div></div>
    </div>
</dialog>
