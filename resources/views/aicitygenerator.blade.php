 <div class="container mt-5">
        <h1 class="mb-4">City desc Generator</h1>
        <form id="cityform">
            @csrf
            <div class="form-group">
                <label for="type">Select type:</label>
                <select class="form-control" name="type" id="type">
                    <option value="thorp">thorp</option>
                    <option value="hamlet">hamlet</option>
                    <option value="village">village</option>
                    <option value="small town">small town</option>
                    <option value="large town">large town</option>
                    <option value="small city">small city</option>
                    <option value="large city">large city</option>
                    <option value="metropolis">metropolis</option>
                </select>
            </div>
            <div class="form-group">
                <label for="location">Select Gender:</label>
                <select class="form-control" name="location" id="location">
                    <option value="coastal">coastal</option>
                    <option value="desert">desert</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Generate Name</button>
        </form>
        <div id="resultcity" class="alert alert-info mt-3" role="alert"></div>
    </div>

    <style>
        #resultcity {
            padding: 10px;
            margin-top: 20px;
            background-color: #DFF0D8; 
            border: 1px solid #3C763D;
            border-radius: 5px;
        }
    </style>
    
    <script>
        $(document).ready(function() {
            $('#cityform').submit(function(event) {
                event.preventDefault();
                var campaignId = '{{ request()->route('campaignId') }}';
                var type = $('#type').val();
                var location = $('#location').val();
                
                $('#resultcity').html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');

                $.ajax({
                    url: '/generate-city/' + campaignId,
                    type: 'POST',
                    data: {
                        type: type,
                        location: location,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#resultcity').html(response.name);
                    },
                    error: function(xhr, status, error) {
                        $('#resultcity').html('<div class="alert alert-danger" role="alert">Error: Failed to generate name</div>');
                        console.error('Error:', error);
                    }
                });
            });
        });
    </script>
</body>
</html>
