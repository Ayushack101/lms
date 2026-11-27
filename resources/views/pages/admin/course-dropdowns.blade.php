<script>
    $(function () {
        const board = $('#board_id');
        const series = $('#series_id');
        const subject = $('#subject_id');
        const book = $('#book_id');
        const allSeries = series.find('option[data-board-id]').clone();
        const initial = {{ Illuminate\Support\Js::from([
            'board' => old('board_id', $selectedBook?->subject?->board_id),
            'series' => old('series_id', $selectedBook?->subject?->series_id),
            'subject' => old('subject_id', $selectedBook?->subject_id),
            'book' => old('book_id', $selectedBook?->id),
        ]) }};
        let subjectRequest = 0;
        let bookRequest = 0;

        function reset(select, label) {
            select.empty().append(new Option(label, '')).prop('disabled', true);
        }

        function populate(select, items, name, selected) {
            items.forEach(item => select.append(new Option(item[name], item.id)));
            select.val(String(selected ?? '')).prop('disabled', items.length === 0);
            if (!select.val()) {
                select.val('');
            }
        }

        function loadBooks(selected = '') {
            const request = ++bookRequest;
            reset(book, 'Select Book');
            if (!book.length || !subject.val()) {
                return;
            }
            reset(book, 'Loading books...');
            $.get(@json(route('books.content.file.books', ['subject_id' => '__ID__'])).replace('__ID__', subject.val()))
                .done(function (response) {
                    if (request !== bookRequest) return;
                    reset(book, 'Select Book');
                    populate(book, response.books, 'book_name', selected);
                })
                .fail(function () {
                    if (request === bookRequest) reset(book, 'Unable to load books');
                });
        }

        function loadSubjects(selected = '', selectedBook = '') {
            const request = ++subjectRequest;
            ++bookRequest;
            reset(subject, 'Select Subject');
            reset(book, 'Select Book');
            if (!series.val()) {
                return;
            }
            reset(subject, 'Loading subjects...');
            $.get(@json(route('books.content.file.subjects', ['seriesId' => '__ID__'])).replace('__ID__', series.val()))
                .done(function (response) {
                    if (request !== subjectRequest) return;
                    reset(subject, 'Select Subject');
                    populate(subject, response.subjects, 'subject_name', selected);
                    loadBooks(selectedBook);
                })
                .fail(function () {
                    if (request === subjectRequest) reset(subject, 'Unable to load subjects');
                });
        }

        function loadSeries(selected = '') {
            ++subjectRequest;
            ++bookRequest;
            reset(series, 'Select Series');
            reset(subject, 'Select Subject');
            reset(book, 'Select Book');
            if (!board.val()) {
                return;
            }
            allSeries.each(function () {
                if (String($(this).data('board-id')) === board.val()) {
                    series.append($(this).clone().prop('selected', false));
                }
            });
            series.val(String(selected ?? '')).prop('disabled', series.find('option').length === 1);
            if (!series.val()) {
                series.val('');
            }
        }

        board.on('change', function () { loadSeries(); });
        series.on('change', function () { loadSubjects(); });
        subject.on('change', function () { loadBooks(); });

        board.val(String(initial.board ?? ''));
        loadSeries(initial.series);
        loadSubjects(initial.subject, initial.book);
    });
</script>
