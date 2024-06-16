<div>
    @php
        $campaignId = request()->route('id');
        $time = \App\Models\Time::where("campaign_id", $campaignId)->first();
    @endphp
    <form action="{{ route('time.update', ['id' => $campaignId]) }}" method="POST" id="time-form">
        @csrf 
        <label for="birthdaytime" style="color:white;">World Time</label>
        <input type="datetime-local" id="birthdaytime" name="birthdaytime" value="{{ sprintf('%04d-%02d-%02dT%02d:%02d', $time->year, $time->month, $time->day, $time->hour, $time->minute) }}">
    </form>
</div>
<script>
    $(document).ready(function() {
        var campaignId = '{{ $campaignId }}';
        $('#birthdaytime').change(function() {
            var formData = $('#time-form').serialize();
            $.ajax({
                url: `/time/${campaignId}`,
                type: 'POST',
                data: formData,
                success: function(response) {
                    console.log('Time updated successfully');
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
