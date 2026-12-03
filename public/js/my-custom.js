function addQuestion() {
    return (
        noteBox() +
        '<form id="fQ" novalidate><div class="addrow"><div class="field"><label for="qin">Your question</label><input type="text" id="qin" maxlength="140" autocomplete="off" placeholder="Do you want a dog someday?"></div><button class="btn primary" type="submit" style="margin-top:26px">Add</button></div><p class="warn" id="warn" aria-live="polite"></p><p class="err" id="err" role="alert"></p></form>' +
        '<div><p class="count" id="qcount"></p><div id="qlist" style="margin-top:8px"></div></div>'
    );
}

function noteBox() {
    return '<div class="note"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.5" stroke-linecap="round"/></svg><div><b>Every question must have a Yes or No answer.</b><br>Good: "Do you like staying in on Fridays?" Not good: "What is your dream holiday?"</div></div>';
}
