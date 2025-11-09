    <div class="container">
        @vite(['resources/js/initTableMonsterSearcherFunctions.js'])
        @vite(['resources/js/initCharacterInserterFunctions.js'])
        @vite(['resources/js/initTableFunctions.js'])
        @vite(['resources/js/roundCounterFunctions.js'])
        @vite(['resources/css/initTableStyle.css'])
        <h1 class="text-center">Character Table</h1>
        <div class="table-responsive">
            <table id="character-table" class="table table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">Name</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <div class="text-center my-3" id = "roundHighlighter">
            </div>
                <div class="container mt-3" id="characterForm">
                    @csrf
                </div>
            </div>