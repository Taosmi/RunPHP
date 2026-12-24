// The logo starts alone. The saying shows up a little later, and then the projects.
// Coming back from a project, everything is there from the start.
var visit = performance.getEntriesByType('navigation')[0];
var pace = visit && visit.type === 'back_forward' ? 0 : 1;

function wait (time) {
    return new Promise(function (resolve) { setTimeout(resolve, time * pace); });
}
function show (id) {
    document.getElementById(id).classList.add('shown');
}

// Without the saying, the page is still complete.
var saying = fetch('/v1/saying', { headers: { 'Content-Type': 'application/json' } })
    .then(function (response) {
        if (!response.ok) {
            throw new Error(response.status);
        }
        return response.json();
    })
    .then(function (data) {
        document.getElementById('quote').textContent = '«' + data.saying.quote + '»';
        document.getElementById('author').textContent = data.saying.author;
        return wait(1200).then(function () { show('saying'); });
    })
    .catch(function () {});

// The projects never wait more than four seconds for the saying.
Promise.race([saying, wait(4000)])
    .then(function () { return wait(1800); })
    .then(function () {
        document.body.classList.add('complete');
        show('projects');
    });
