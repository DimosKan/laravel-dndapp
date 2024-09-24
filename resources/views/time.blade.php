<div>
    @php
        $campaignId = App::make('campaignId');
    @endphp
    <form action="/time/$campaignId/update" method="POST" id="time-form">
        @csrf 
        <label for="birthdaytime" style="color:white;">World Time</label>
        <input type="datetime-local" id="birthdaytime" name="birthdaytime" value="">
    </form>
</div>
<script>
   $(document).ready(function() {
    const url = window.location.pathname;
    const campaignId = url.split('/').pop();

    $.ajax({
        url: `/time/${campaignId}/get`,
        type: 'GET',
        success: function(response) {
            $('#birthdaytime').val(response.time);

            updateWeatherLabel(response.weather);
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });

    $('#birthdaytime').change(function() {
        var formData = $('#time-form').serialize();
        $.ajax({
            url: `/time/${campaignId}/update`,
            type: 'POST',
            data: formData,
            success: function(response) {
                updateWeatherLabel(response.weather);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    function updateWeatherLabel(weather) {
        $('#weather-label').remove();

        if (weather === 'EXTREME') {
            $('<span>', {
                id: 'weather-label',
                text: ' (EXTREME)',
                css: { 'color': 'red', 'font-weight': 'bold' }
            }).insertAfter('#birthdaytime');
        }
    }
});

</script>
