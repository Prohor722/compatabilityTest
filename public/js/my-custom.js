function qEditor(who, maxLeft) {
    return (
        noteBox() +
        '<form id="fQ" novalidate><div class="addrow"><div class="field"><label for="qin">Your question</label><input type="text" id="qin" maxlength="140" autocomplete="off" placeholder="Do you want a dog someday?"></div><button class="btn primary" type="submit" style="margin-top:26px">Add</button></div><p class="warn" id="warn" aria-live="polite"></p><p class="err" id="err" role="alert"></p></form>' +
        '<div><p class="count" id="qcount"></p><div id="qlist" style="margin-top:8px"></div></div>'
    );
}
