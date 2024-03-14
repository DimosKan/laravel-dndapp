<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div>
        @php
            $time = \App\Models\Time::first();
        @endphp
        
        <form action="{{ route('time.update') }}" method="POST" id="time-form">
            @csrf
            
            <div class="form-row ml-4">
                <div class="form-group col-md-1">
                    <label for="year">Year:</label>
                    <input type="number" id="year" name="year" value="{{ $time->year }}" class="form-control time-input">
                </div>
                <div class="form-group col-md-1">
                    <label for="month">Month:</label>
                    <input type="number" id="month" name="month" value="{{ $time->month }}" class="form-control time-input">
                </div>
                <div class="form-group col-md-1">
                    <label for="day">Day:</label>
                    <input type="number" id="day" name="day" value="{{ $time->day }}" class="form-control time-input">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-1 ml-4">
                    <label for="hour">Hour:</label>
                    <input type="number" id="hour" name="hour" value="{{ $time->hour }}" class="form-control time-input">
                </div>
                <div class="form-group col-md-1">
                    <label for="minute">Minute:</label>
                    <input type="number" id="minute" name="minute" value="{{ $time->minute }}" class="form-control time-input">
                </div>
                <div class="form-group col-md-1">
                    <label for="second">Second:</label>
                    <input type="number" id="second" name="second" value="{{ $time->second }}" class="form-control time-input">
                </div>
            </div>
        </form>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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
