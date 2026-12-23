// Gets some data from the API.
function get (url) {
    return fetch(url, { headers: { 'Content-Type': 'application/json' } }).then(function (response) {
        if (!response.ok) {
            throw new Error(response.status);
        }
        return response.json();
    });
}

// Shows a random saying. Without it, the page is still complete.
get('/v1/saying').then(function (data) {
    document.getElementById('quote').textContent = '«' + data.saying.quote + '»';
    document.getElementById('author').textContent = data.saying.author;
    document.getElementById('saying').hidden = false;
}).catch(function () {});

// Shows the projects.
get('/v1/projects').then(function (data) {
    data.projects.forEach(function (project) {
        var section = projectSection(project);
        document.getElementById('projects').appendChild(section);
        watch(section);
    });
}).catch(function () {
    document.getElementById('notice').hidden = false;
});

// Fills a copy of the project template. What a project does not have is removed.
function projectSection (project) {
    var section = document.getElementById('project').content.cloneNode(true).querySelector('section');
    section.dataset.scene = project.scene;
    section.querySelector('.name').textContent = project.name;
    section.querySelector('.description').textContent = project.text;
    fill(section, 'small', project.subtitle, function (small) {
        small.textContent = project.subtitle;
    });
    fill(section, 'img', project.image, function (img) {
        section.classList.add('wide');
        img.width = project.size[0];
        img.height = project.size[1];
        img.alt = project.alt;
        img.src = project.image;
    });
    fill(section, 'pre', project.code, function (pre) {
        pre.querySelector('code').textContent = project.code;
    });
    fill(section, '.link', project.url, function (link) {
        link.querySelector('a').href = project.url;
        link.querySelector('a').textContent = project.link;
    });
    return section;
}

function fill (section, selector, value, write) {
    var element = section.querySelector(selector);
    if (value) {
        write(element);
    } else {
        element.remove();
    }
}

// The page takes the colours of the section in the middle of the screen.
var scenes = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
        if (entry.isIntersecting) {
            document.body.dataset.scene = entry.target.dataset.scene;
        }
    });
}, { rootMargin: '-50% 0px -50% 0px' });
scenes.observe(document.querySelector('.hero'));

// A line leaves the brain and goes through every project, like the circuits of
// the logo. It is drawn while the visitor scrolls down.
var trace = document.querySelector('#trace path');
var still = window.matchMedia('(prefers-reduced-motion: reduce)');
var steps = [];

// Turns a list of points into a path, with the corners cut as in a circuit.
function route (points) {
    var path = 'M' + points[0].join(' ');
    for (var i = 1; i < points.length - 1; i++) {
        var a = points[i - 1], b = points[i], c = points[i + 1];
        var before = Math.hypot(a[0] - b[0], a[1] - b[1]), after = Math.hypot(c[0] - b[0], c[1] - b[1]);
        var cut = Math.min(28, before / 2, after / 2);
        if (cut) {
            path += ' L' + [b[0] + (a[0] - b[0]) * cut / before, b[1] + (a[1] - b[1]) * cut / before,
                b[0] + (c[0] - b[0]) * cut / after, b[1] + (c[1] - b[1]) * cut / after].join(' ');
        }
    }
    return path + ' L' + points[points.length - 1].join(' ');
}

// The position of a point of an element, from the top left of the page.
function place (element, x, y) {
    var box = element.getBoundingClientRect(), page = document.body.getBoundingClientRect();
    return [box.left - page.left + box.width * x, box.top - page.top + box.height * y];
}

function layout () {
    var brain = document.querySelector('.brain');
    var narrow = window.matchMedia('(max-width: 640px)').matches;
    var side = document.body.clientWidth - 10;
    var stops = Array.from(document.querySelectorAll('.media > *')).map(function (item) {
        return { from: place(item, 0.5, 0.01), to: place(item, 0.5, 0.99) };
    });
    var end = place(document.querySelector('footer'), 0.5, 0);
    stops.push({ from: [end[0], end[1] + 52] });
    // Where the middle line of the brain ends.
    var start = place(brain, 0.471, 0.94);
    var path = '';
    stops.forEach(function (stop) {
        var points = [start];
        if (narrow) {
            // The text is under the drawing: go round it by the edge.
            points.push([start[0], start[1] + 36], [side, start[1] + 36], [side, stop.from[1] - 36], [stop.from[0], stop.from[1] - 36]);
        } else {
            var middle = stop.from[1] - Math.min(70, (stop.from[1] - start[1]) / 2);
            points.push([start[0], middle], [stop.from[0], middle]);
        }
        points.push(stop.from);
        path += route(points) + ' ';
        start = stop.to;
    });
    trace.setAttribute('d', path);
    // As wide as the lines of the brain.
    document.body.style.setProperty('--trace', Math.max(4, Math.min(9, brain.clientWidth / 75)) + 'px');
    // The height reached at each length of the line.
    var length = trace.getTotalLength();
    steps = [];
    for (var i = 0; i <= 300; i++) {
        steps.push([length * i / 300, trace.getPointAtLength(length * i / 300).y]);
    }
    draw();
}

function draw () {
    if (still.matches || !steps.length) {
        trace.style.strokeDasharray = 'none';
        return;
    }
    var reach = window.scrollY + window.innerHeight * 0.75;
    var bottom = window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 2;
    var total = steps[steps.length - 1][0], drawn = total;
    for (var i = 0; !bottom && i < steps.length; i++) {
        if (steps[i][1] > reach) {
            drawn = steps[i][0];
            break;
        }
    }
    trace.style.strokeDasharray = drawn + ' ' + total;
}

window.addEventListener('scroll', function () { requestAnimationFrame(draw); }, { passive: true });
var resized = new ResizeObserver(layout);
document.querySelectorAll('body, .brain, .saying').forEach(function (element) {
    resized.observe(element);
});

// Follows a new section: its colours and its place in the line.
function watch (section) {
    scenes.observe(section);
    section.querySelectorAll('.media > *, .text').forEach(function (element) {
        resized.observe(element);
    });
}
