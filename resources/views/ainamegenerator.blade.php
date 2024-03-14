<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Name Generator</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom CSS for result section */
        #result {
            padding: 10px;
            margin-top: 20px;
            background-color: #DFF0D8; /* Bootstrap success color */
            border: 1px solid #3C763D; /* Bootstrap success border color */
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Name Generator</h1>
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
        <div id = 'result' class="alert alert-info mt-3 " role="alert"></div>
    </div>

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#nameForm').submit(function(event) {
                event.preventDefault();
                
                var race = $('#race').val();
                var gender = $('#gender').val();
                
                $.ajax({
                    url: '/generate-name',
                    type: 'POST',
                    data: {
                        race: race,
                        gender: gender,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#result').text(response.name);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            });
        });
    </script>
</body>
</html>
