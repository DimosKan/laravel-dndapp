@vite(['resources/js/diceRollsTableFunctions.js'])
@vite(['resources/css/diceRollsTableStyle.css'])
<div class="container mt-5">
    <h1>Roll Dice</h1>
    <form id="roll-form">
        @csrf
        <div id="dice-fields">
            <div class="form-group dice-field">
                <select name="dice[]" class="form-control dice">
                    <option value="4">D4</option>
                    <option value="6">D6</option>
                    <option value="8">D8</option>
                    <option value="10">D10</option>
                    <option value="12">D12</option>
                    <option value="20">D20</option>
                </select>
                <input type="number" name="quantity[]" class="form-control quantity" min="1" value="1">
                <button type="button" class="btn btn-danger remove-field">-</button>
            </div>
        </div>
        <button type="button" id="add-field" class="btn btn-primary btn-sm">Add Dice Field</button>
        <button type="submit" class="btn btn-success btn-sm">Roll</button>
    </form>

    <div id="resultroll" class="alert alert-info mt-3" role="alert"></div>

    <div class="mt-5">
        <h2 id="collapseButton" data-toggle="collapse" href="#collapsingTable">Dice Roll Logs</h2>
        <div id = "collapsingTable" class = "collapse">
            <table class="table table-bordered rollhistory">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Dice Type</th>
                        <th>Result</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody id="logTableBody">
                </tbody>
            </table>
            <nav aria-label="Page navigation">
                <ul class="pagination" id="paginationLinks"></ul>
            </nav>
        </div>
    </div>
</div>
<div class="modal fade" id="hoverModal" tabindex="-1" aria-labelledby="hoverModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="hoverModalLabel">Full Value</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="hoverModalContent"></p>
            </div>
        </div>
    </div>
</div>
