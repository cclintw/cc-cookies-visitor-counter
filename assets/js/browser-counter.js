(function () {
    'use strict';

    if (typeof window.cccvcCounter === 'undefined') {
        return;
    }

    var settings = window.cccvcCounter;

    function getCookie(name) {
        return document.cookie.split(';').map(function (cookie) {
            return cookie.trim();
        }).filter(function (cookie) {
            return cookie.indexOf(name + '=') === 0;
        }).map(function (cookie) {
            return decodeURIComponent(cookie.substring(name.length + 1));
        })[0] || '';
    }

    function createUuid() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }

        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (char) {
            var random = Math.random() * 16 | 0;
            var value = char === 'x' ? random : (random & 0x3 | 0x8);
            return value.toString(16);
        });
    }

    function setCookie(name, value) {
        var expires = new Date(Date.now() + 31536000000).toUTCString();

        document.cookie = name + '=' + encodeURIComponent(value) +
            '; expires=' + expires +
            '; path=/' +
            '; SameSite=Lax';
    }

    function updateText(selector, value) {
        document.querySelectorAll(selector).forEach(function (node) {
            node.textContent = Number(value).toLocaleString();
        });
    }

    function recordVisit(visitorId) {
        var body = new URLSearchParams();

        body.set('action', settings.action);
        body.set('nonce', settings.nonce);
        body.set('visitor_id', visitorId);

        fetch(settings.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: body.toString()
        }).then(function (response) {
            return response.json();
        }).then(function (payload) {
            if (!payload || !payload.success || !payload.data) {
                return;
            }

            updateText('.cccvc-total-count', payload.data.total);
            updateText('.cccvc-today-count', payload.data.today);
        }).catch(function () {});
    }

    var visitorId = getCookie(settings.cookieName);

    if (!visitorId) {
        visitorId = createUuid();
        setCookie(settings.cookieName, visitorId);
    }

    recordVisit(visitorId);
})();
