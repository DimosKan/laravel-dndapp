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
