  <div class="container mt-5">
        <h1 class="mb-4">NPC Generator</h1>
        <form id="nameForm">
            @csrf
            <div class="form-group">
                <label for="race">Select Race:</label>
                <select class="form-control" name="race" id="race">
                    <option value="orc">Orc</option>
                    <option value="human">Human</option>
                    <option value="dwarf">Dwarf</option>
                    <option value="dragonborn">Dragonborn</option>
                    <option value="tiefling">Tiefling</option>
                    <option value="elf">Elf</option>
                </select>
            </div>
            <div class="form-group">
                <label for="gender">Select Gender:</label>
                <select class="form-control" name="gender" id="gender">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Generate Name</button>
        </form>
        <div id="result" class="alert alert-info mt-3" role="alert"></div>
    </div>

    <style>
        #result {
            padding: 10px;
            margin-top: 20px;
            background-color: #DFF0D8; 
            border: 1px solid #3C763D;
            border-radius: 5px;
        }
    </style>

    <script>
        $(document).ready(function() {
            $('#nameForm').submit(function(event) {
                event.preventDefault();
                
                var race = $('#race').val();
                var gender = $('#gender').val();
                
                $('#result').html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');

                $.ajax({
                    url: '/generate-name',
                    type: 'POST',
                    data: {
                        race: race,
                        gender: gender,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        // Remove loading indicator and display result
                        $('#result').text(response.name);
                    },
                    error: function(xhr, status, error) {
                        // Remove loading indicator and display error message
                        $('#result').html('<div class="alert alert-danger" role="alert">Error: Failed to generate name</div>');
                        console.error('Error:', error);
                    }
                });
            });
        });
    </script>
