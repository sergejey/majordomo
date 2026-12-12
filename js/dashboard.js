function mjThemeToggle() {
    var cur = document.documentElement.getAttribute('data-theme');
    var next = (cur === 'dark') ? 'light' : 'dark';
    document.cookie = 'user_theme=' + next + '; path=/; max-age=' + (180 * 24 * 60 * 60);
    location.reload();
    return false;
}

function leftPanelToggle() {
    var panel = $("#leftPanel");
    var layout = $(".mj-topbar > tbody > tr:last-child");
    panel.toggleClass("is-collapsed");
    layout.toggleClass("is-collapsed", panel.hasClass("is-collapsed"));
    return false;
}

function resizeWorkspace() {
    var header = $(".mj-topbar > tbody > tr:first-child").outerHeight() || 0;
    var available = Math.max(180, window.innerHeight - header);
    iFrameHeight = available;
    $("#navFrame").height(available);
    $("#tabs").height(available);
    if (window.innerWidth <= 768) { $("#tabs > ul").css('min-height', header + 'px'); }
    else { $("#tabs > ul").css('min-height', ''); }
    var tabsNav = ($("#tabs > ul").outerHeight() || 42);
    $("#tabs > div").height(Math.max(100, available - tabsNav));
    $("#tabs iframe").height(available - tabsNav);
}

var connOk = true;
function connWsActive() { return (typeof startedWebSockets !== 'undefined' && startedWebSockets == 1); }
function setConnState(state) {
    var el = document.getElementById('homeIcon');
    if (!el) return;
    var labels = window.MJ_CONN || { ws:'WebSocket', poll:'polling', off:'offline' };
    el.classList.remove('conn-ws', 'conn-poll', 'conn-off');
    var txt;
    if (state === 'ws')        { el.classList.add('conn-ws');   txt = labels.ws; }
    else if (state === 'poll') { el.classList.add('conn-poll'); txt = labels.poll; }
    else                       { el.classList.add('conn-off');  txt = labels.off; }
    el.title = txt;
    var link = el.closest ? el.closest('a') : el.parentNode;
    if (link) link.title = txt;
}
function refreshConnState() {
    if (connWsActive()) setConnState('ws');
    else if (connOk)    setConnState('poll');
    else                setConnState('off');
}

$(document).ready(function() {
    $("#leftPanel").removeClass("is-collapsed");
    $(".mj-topbar > tbody > tr:last-child").removeClass("is-collapsed");
    resizeWorkspace();
    $(window).on("resize orientationchange", resizeWorkspace);

    $(document).ajaxSuccess(function(){ connOk = true;  refreshConnState(); });
    $(document).ajaxError(function(){   connOk = false; refreshConnState(); });
    if ($.subscribe) {
        $.subscribe('wsConnected',    function(){ refreshConnState(); });
        $.subscribe('wsData',         function(){ connOk = true; refreshConnState(); });
        $.subscribe('wsDisconnected', function(){ refreshConnState(); }); // startedWebSockets is already 0 here
    }
    refreshConnState();
});
