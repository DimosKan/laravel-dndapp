<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herbalism Profession Algorithm</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Herbalism Profession Algorithm</h1>
        <div class="row">
            <div class="col-md-6">
                <form>
                    <div class="form-group">
                        <label for="hours">Number of Hours:</label>
                        <input type="number" class="form-control" id="hours" name="hours" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="mode">Mode:</label>
                        <select class="form-control" id="mode" name="mode">
                            <option value="specific">Specific</option>
                            <option value="non-specific">Non-specific</option>
                        </select>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="rareCheckbox">
                        <label class="form-check-label" for="rareCheckbox">Rare</label>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="handleSubmit()">Submit</button>
                </form>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-6">
                <div id="output"></div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and jQuery (optional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>

const commonFlowers = ["Rosemary", "Lavender", "Chamomile", "Sage", "Thyme"];
const rareFlowers = ["Nightshade", "Mandrake", "Wolfsbane", "Belladonna", "Foxglove"];

        // JavaScript code goes here
        // Function to roll a dice with specified sides
        function rollDice(sides) {
            return Math.floor(Math.random() * sides) + 1;
        }

        // Function to calculate specific mode
        function specificMode(hours, rare) {
            let totalFound = 0;
            for (let i = 0; i < hours; i++) {
                const roll = rollDice(100);
                if (roll >= 51) {
                    if (rare) {
                        totalFound += rollDice(8);
                    } else {
                        totalFound += rollDice(10);
                    }
                }
            }
            return totalFound;
        }

        // Function to calculate non-specific mode
        function nonSpecificMode(hours) {
    let commonFound = 0;
    let rareFound = 0;
    for (let i = 0; i < hours; i++) {
        const roll = rollDice(4);
        if (roll < 4) {
            const commonIndex = rollDice(commonFlowers.length) - 1;
            commonFound++;
            console.log(`You found ${commonFlowers[commonIndex]}.`);
        } else {
            const rareIndex = rollDice(rareFlowers.length) - 1;
            rareFound++;
            console.log(`You found ${rareFlowers[rareIndex]}.`);
        }
    }
    return { common: commonFound, rare: rareFound };
}


        // Function to handle form submission
        function handleSubmit() {
    const hours = parseInt(document.getElementById("hours").value);
    const mode = document.getElementById("mode").value;
    const rareCheckbox = document.getElementById("rareCheckbox");
    const rare = rareCheckbox.checked;
    const outputDiv = document.getElementById("output");

    if (!isNaN(hours) && hours > 0) {
        let total = 0;
        if (mode === "specific") {
            if (rare) {
                total = specificMode(hours, true);
            } else {
                total = specificMode(hours, false);
            }
            outputDiv.innerHTML = `<p class="text-success">In specific mode, you found <strong>${total}</strong> of the specific herb.</p>`;
        } else if (mode === "non-specific") {
            const results = nonSpecificMode(hours);
            outputDiv.innerHTML = `<p class="text-success">In non-specific mode, you found <strong>${results.common}</strong> common herbs and <strong>${results.rare}</strong> rare herbs.</p>`;
        } else {
            outputDiv.innerHTML = `<p class="text-danger">Invalid mode selected.</p>`;
        }
    } else {
        outputDiv.innerHTML = `<p class="text-danger">Please input a valid number of hours.</p>`;
    }
}
    </script>
</body>
</html>
