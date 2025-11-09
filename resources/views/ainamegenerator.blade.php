  <div class="container mt-5">
    @vite(['resources/css/aiGeneratorStyle.css'])
    @vite(['resources/js/aiGeneratorFunctions.js'])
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
        <div id="resultNpcGenerator" class="alert alert-info mt-3" role="alert"></div>
    </div>