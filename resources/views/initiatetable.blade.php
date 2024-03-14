<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Input</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
@if ($characters)
<div class="container mt-5">
    <h2>Characters</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>HP</th>
                <th>Init</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($characters as $character)
            <tr>
                <td>{{ $character['name'] }}</td>
                <td><input type="number" class="form-control editable-hp" value="{{ $character['hp'] }}"></td>
                <td>{{ $character['init'] }}</td>
                <td><button class="btn btn-danger remove-character" data-id="{{ $character['id'] }}">-</button></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="container mt-3">
    <h5>Add Character</h5>
    <form method="post" action="{{ route('addCharacter') }}" class="row">
        @csrf
        <div class="form-group col-md-4">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group col-md-4">
            <label for="hp">HP:</label>
            <input type="number" name="hp" id="hp" class="form-control" required>
        </div>
        <div class="form-group col-md-4">
            <label for="init">Init:</label>
            <input type="number" name="init" id="init" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary ml-3">Add Character</button>
        <button id="reset-table" class="btn btn-primary ml-2">Reset Table</button>
    </form>

</div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        
        const removeButtons = document.querySelectorAll('.remove-character');
        removeButtons.forEach(button => {
            button.addEventListener('click', function () {
                const characterId = button.getAttribute('data-id');
                fetch(`/remove-character/${characterId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(response => {
                    if (response.ok) {
                        button.closest('tr').remove(); 
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        });

        const resetButton = document.getElementById('reset-table');
        if (resetButton) { 
            resetButton.addEventListener('dblclick', function () {
                fetch('/reset-table', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(response => {
                    if (response.ok) {
                        const tbody = document.querySelector('tbody');
                        if (tbody) {
                            tbody.innerHTML = '';
                        }
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        }
    });
</script>
