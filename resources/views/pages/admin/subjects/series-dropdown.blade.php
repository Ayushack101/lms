<script>
    $(function () {
        const board = $('#board_id');
        const series = $('#series_id');
        let requestVersion = 0;

        series.prop('disabled', !board.val() || series.find('option').length === 1);

        board.on('change', function () {
            const version = ++requestVersion;
            const boardId = board.val();
            series.empty().append(new Option('Select Series', '')).prop('disabled', true);

            if (!boardId) {
                return;
            }

            series.empty().append(new Option('Loading series...', ''));
            $.get(@json(route('subjects.series', ['board_id' => '__ID__'])).replace('__ID__', boardId))
                .done(function (response) {
                    if (version !== requestVersion) {
                        return;
                    }

                    series.empty().append(new Option('Select Series', ''));
                    response.forEach(item => series.append(new Option(item.series_name, item.id)));
                    series.prop('disabled', response.length === 0);
                })
                .fail(function () {
                    if (version === requestVersion) {
                        series.empty().append(new Option('Unable to load series', '')).prop('disabled', true);
                    }
                });
        });
    });
</script>
