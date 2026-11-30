const setupToken = new URLSearchParams(location.hash.slice(1)).get('token');
if (setupToken) {
    document.querySelector('#token').value = setupToken;
    history.replaceState(null, '', location.pathname + location.search);
}
