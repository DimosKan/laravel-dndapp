<div class="container mt-5">

<button id = 'eventPicker' class = 'btn-warning'>Click me for random event</button>

<div id="resultingEvent" class="alert alert-info mt-3" role="alert"></div>
</div>

<script>
    $('#eventPicker').click(function() {
        const url = window.location.pathname;
        const campaignId = url.split('/').pop();
        $.ajax({
            url: `/campaign/${campaignId}/pickEvent`,
            type: 'GET',
            success: function(response) {
                $('#resultingEvent').text('Result: ' + response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });
</script>