<meta name="csrf-token" content="{{ csrf_token() }}">
<form method="post" action="{{ route('rollDice') }}">
    @csrf
    <div id="dice-fields">
        <div class="dice-field">
            <label for="dice">Select Dice:</label>
            <select name="dice[]" class="dice">
                <option value="4">D4</option>
                <option value="6">D6</option>
                <option value="8">D8</option>
                <option value="10">D10</option>
                <option value="12">D12</option>
                <option value="20">D20</option>
            </select>
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity[]" class="quantity" min="1" value="1">
            <button type="button" class="remove-field">-</button>
        </div>
    </div>
    <button type="button" id="add-field">Add Dice Field</button>
    <button type="submit">Roll</button>
</form>

@isset($result)
    <p>Result: {{ $result }}</p>
@endisset

<!-- resources/views/characters.blade.php -->
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>HP</th>
            <th>Init</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($characters))
            @foreach($characters as $character)
                <tr>
                    <td>{{ $character['name'] }}</td>
                    <td><input type="number" class="editable-hp" value="{{ $character['hp'] }}"></td>
                    <td>{{ $character['init'] }}</td>
                    <td><button class="remove-character" data-id="{{ $character['id'] }}">-</button></td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
<button id="reset-table">Reset Table</button>
<form method="post" action="{{ route('addCharacter') }}">
    @csrf
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" required>
    <label for="hp">HP:</label>
    <input type="number" name="hp" id="hp" required>
    <label for="init">Init:</label>
    <input type="number" name="init" id="init" required>
    <button type="submit">Add Character</button>
</form>
<script>
    document.addEventListener('DOMContentLoaded', function () {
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
                        button.closest('tr').remove(); // Remove the row from the table
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        });

        const resetButton = document.getElementById('reset-table');
        if (resetButton) { // Check if the reset button exists
            resetButton.addEventListener('click', function () {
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
                            tbody.innerHTML = ''; // Clear the table body
                        }
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        }
    });
</script>




<script>
    document.addEventListener('DOMContentLoaded', function () {
        const addButton = document.getElementById('add-field');
        const diceFields = document.getElementById('dice-fields');

        addButton.addEventListener('click', function () {
            const newField = diceFields.firstElementChild.cloneNode(true);
            newField.querySelector('.quantity').value = 1;
            diceFields.appendChild(newField);
        });

        diceFields.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-field')) {
                const fieldCount = diceFields.childElementCount;
                if (fieldCount > 1) {
                    event.target.parentNode.remove();
                }
            }
        });
    });
</script>
