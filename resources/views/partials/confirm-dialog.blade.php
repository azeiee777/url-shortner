{{-- Opened by any form or link with data-confirm. Add data-confirm-reason to ask for a written reason. --}}
<dialog class="dialog" id="confirm-dialog" aria-labelledby="confirm-title">
    <form method="dialog" class="stack">
        <h2 id="confirm-title" style="font-size:1.3rem">Are you sure?</h2>
        <p class="muted" data-confirm-text></p>
        <div class="field" data-confirm-reason hidden><label for="confirm-reason">Reason</label><textarea class="input" id="confirm-reason" maxlength="500"></textarea></div>
        <div class="row" style="justify-content:flex-end"><button type="submit" class="btn quiet" value="cancel" formnovalidate autofocus>Cancel</button><button type="submit" class="btn danger" value="confirm" data-confirm-button>Confirm</button><a class="btn danger" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" data-confirm-link hidden>Continue</a></div>
    </form>
</dialog>
