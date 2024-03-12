@if ($characters)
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
            @foreach($characters as $character)
                <tr>
                    <td>{{ $character['name'] }}</td>
                    <td><input type="number" class="editable-hp" value="{{ $character['hp'] }}"></td>
                    <td>{{ $character['init'] }}</td>
                    <td><button class="remove-character" data-id="{{ $character['id'] }}">-</button></td>
                </tr>
            @endforeach
    </tbody>
</table>
@endif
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
