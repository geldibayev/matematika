$(function () {
    const form = $('#termSearch');
    const input = form.find('input');
    const results = form.find('.term-search-results');
    let timer;
    let request;

    function show(terms) {
        results.empty().prop('hidden', false);
        if (!terms.length) {
            results.append($('<p class="text-secondary">').text('Maǵlıwmat tabılmadı'));
        }
        terms.forEach(function (term) {
            $('<a>').attr('href', term.url).append(
                $('<span class="fw-bold">').text(term.term_qq),
                $('<span class="badge text-bg-light ms-2">').text(term.book),
                $('<div class="small text-secondary">').text(term.term_ru + ' · ' + term.term_en)
            ).appendTo(results);
        });
    }

    input.on('input', function () {
        const query = input.val().trim();
        clearTimeout(timer);
        if (request) {
            request.abort();
        }
        results.empty().prop('hidden', true);
        if (query.length < 2) {
            return;
        }
        timer = setTimeout(function () {
            request = $.getJSON(form.attr('action'), {q: query}).done(show);
        }, 200);
    });

    form.on('submit', function (event) {
        event.preventDefault();
        const first = results.find('a').get(0);
        if (first) {
            first.click();
        }
    });

    $(document).on('click keyup', function (event) {
        if (event.key === 'Escape' || !form.get(0).contains(event.target)) {
            results.prop('hidden', true);
        }
    });
    input.on('focus', function () {
        results.prop('hidden', !results.children().length);
    });
});
