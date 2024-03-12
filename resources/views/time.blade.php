<!-- resources/views/time.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time</title>
</head>
<body>
    <h1>Time Input</h1>
    
    {{-- Retrieve time data --}}
    @php
        $time = \App\Models\Time::firstOrCreate([
            'year' => 2022,
            'month' => 1,
            'day' => 1,
            'hour' => 0,
            'minute' => 0,
            'second' => 0
        ]);
    @endphp
    
    <form action="{{ route('time.update') }}" method="POST" id="time-form">
        @csrf
        
        <label for="year">Year:</label>
        <input type="number" id="year" name="year" value="{{ $time->year }}" class="time-input">
        <br>
        
        <label for="month">Month:</label>
        <input type="number" id="month" name="month" value="{{ $time->month }}" class="time-input">
        <br>
        
        <label for="day">Day:</label>
        <input type="number" id="day" name="day" value="{{ $time->day }}" class="time-input">
        <br>
        
        <label for="hour">Hour:</label>
        <input type="number" id="hour" name="hour" value="{{ $time->hour }}" class="time-input">
        <br>
        
        <label for="minute">Minute:</label>
        <input type="number" id="minute" name="minute" value="{{ $time->minute }}" class="time-input">
        <br>
        
        <label for="second">Second:</label>
        <input type="number" id="second" name="second" value="{{ $time->second }}" class="time-input">
        <br>
        
        <button type="submit">Update Time</button>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.time-input').change(function() {
                var formData = $('#time-form').serialize();
                $.ajax({
                    url: '{{ route('time.update') }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log(response);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>
