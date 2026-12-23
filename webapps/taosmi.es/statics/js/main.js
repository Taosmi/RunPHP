// Loads and shows a random saying. Without it, the page is still complete.
fetch('/v1/saying', { headers: { 'Content-Type': 'application/json' } })
    .then(function (response) {
        if (!response.ok) {
            throw new Error(response.status);
        }
        return response.json();
    })
    .then(function (data) {
        document.getElementById('quote').textContent = '«' + data.saying.quote + '»';
        document.getElementById('author').textContent = data.saying.author;
        document.getElementById('saying').hidden = false;
    })
    .catch(function () {});
