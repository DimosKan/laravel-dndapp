   <div>
        @php
            $time = \App\Models\Time::first();
        @endphp
        

        <form action="{{ route('time.update') }}" method="POST" id="time-form">
            @csrf 
            <label for="birthdaytime" style = "color:white;">World Time</label>
            <input type="datetime-local" id="birthdaytime" name="birthdaytime" value="{{ sprintf('%04d-%02d-%02dT%02d:%02d', $time->year, $time->month, $time->day, $time->hour, $time->minute) }}">
        </form>
    </div>
    <script>
        $(document).ready(function() {
            $('.time-input').change(function() {
                var formData = $('#time-form').serialize();
                $.ajax({
                    url: '{{ route('time.update') }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>