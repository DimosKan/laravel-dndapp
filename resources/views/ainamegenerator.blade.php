<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Name Generator</title>
</head>
<body>
    <h1>Name Generator</h1>
    <form id="nameForm">
        @csrf <!-- Laravel CSRF token -->
        <label for="race">Select Race:</label>
        <select name="race" id="race">
            <option value="Dwarf">Dwarf</option>
            <option value="Dragonborn">Dragonborn</option>
            <option value="Human">Human</option>
            <option value="Elf">Elf</option>
            <option value="Gnome">Gnome</option>
        </select>
        <button type="submit">Generate Name</button>
    </form>
    <div id="result"></div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#nameForm').submit(function(event) {
            event.preventDefault();
            
            var race = $('#race').val();
            
            $.ajax({
                headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                url: '/generate-name?race=' + race, // Pass race as a query parameter
                type: 'POST',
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
