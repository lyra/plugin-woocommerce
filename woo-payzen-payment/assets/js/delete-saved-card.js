function payzenReplaceDeleteLinks() {
    var links = document.querySelectorAll('a.delete');

    Array.prototype.forEach.call(links, function(link) {
        var query = link.search;
        var gateway = /(?:[?&])wc-api=WC_Gateway_Payzen_Delete_Saved_Identifier(?:&|$)/.test(query);
        var card = /(?:[?&])delete-saved-card=([^&]+)/.exec(query);
        if (! gateway || ! card) {
            return;
        }

        var form = document.createElement('form');
        form.method = 'post';
        form.action = link.href;
        form.style.display = 'inline';

        var id = document.createElement('input');
        id.type = 'hidden';
        id.name = 'delete-saved-card';
        id.value = decodeURIComponent(card[1].replace(/\+/g, ' '));
        form.appendChild(id);

        var nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'nonce';
        nonce.value = payzenDeleteSavedCard.nonce;
        form.appendChild(nonce);

        var button = document.createElement('button');
        button.type = 'submit';
        button.className = link.className;
        button.textContent = link.textContent;
        if (link.hasAttribute('aria-label')) {
            button.setAttribute('aria-label', link.getAttribute('aria-label'));
        }
        form.appendChild(button);
        link.parentNode.replaceChild(form, link);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', payzenReplaceDeleteLinks);
} else {
    payzenReplaceDeleteLinks();
}
