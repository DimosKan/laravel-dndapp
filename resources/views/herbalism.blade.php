<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herbalism Profession Algorithm</title>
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
                    <div class="form-group form-check" id="rareContainer">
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
    <style>
        .container {
            background: rgba(255, 255, 255, 0.7);
            box-shadow: rgba(50, 50, 93, 0.25) 0px 30px 60px -12px inset, rgba(0, 0, 0, 0.3) 0px 18px 36px -18px inset;
            border-radius: 10px
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>

        const commonFlowers = ["Peacebloom", "Silverleaf", "Earthroot", "Mageroyal", "Briarthorn", "Stranglekelp", "Bruiseweed", "Grave Moss (if near graveyard)", "Wild Steelbloom", "Kingsblood", "Argyrius' whisker", "Liferoot", "Fadeleaf", "Goldthorn", "Dragon's Teeth", "Firebloom", "Sungrass", "Blidweed", "Ghost Mushroom", "Heritel's tears", "Golden Sansam", "Mountain Silversage", "Sorrowmoss", "Icecap"];
        const rareFlowers = ["Purple Lotus", "Dreamfoil", "Black Lotus", "Fel Lotus"];

        function rollDice(sides) {
            return Math.floor(Math.random() * sides) + 1;
        }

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

        function nonSpecificMode(hours) {
            let collectedHerbs = {};

            for (let i = 0; i < hours; i++) {
                const roll = rollDice(4);
                let herbArray = roll < 4 ? commonFlowers : rareFlowers; // Determine which array to choose from
                const herbIndex = rollDice(herbArray.length);
                const herbName = herbArray[herbIndex - 1];

                const quantity = roll < 4 ? rollDice(10) : rollDice(8);

                if (!collectedHerbs.hasOwnProperty(herbName)) {
                    collectedHerbs[herbName] = quantity;
                } else {
                    collectedHerbs[herbName] += quantity;
                }
            }

            return collectedHerbs;
        }

        function handleSubmit() {
            const hours = parseInt(document.getElementById("hours").value);
            const mode = document.getElementById("mode").value;
            const outputDiv = document.getElementById("output");
            const rare = rareCheckbox.checked;
            if (!isNaN(hours) && hours > 0) {
                let results = {};
                if (mode === "specific") {
                    if (rare) {
                        total = specificMode(hours, true);
                    } else {
                        total = specificMode(hours, false);
                    }
                    outputDiv.innerHTML = `<p class="text-success">In specific mode, you found <strong>${total}</strong> of the specific herb.</p>`;
                } else if (mode === "non-specific") {
                    results = nonSpecificMode(hours);
                    let output = "<p class='text-success'>In non-specific mode, you found:</p>";
                    for (const herb in results) {
                        output += `<p><strong>${results[herb]}</strong> ${herb}</p>`;
                    }
                    outputDiv.innerHTML = output;
                } else {
                    outputDiv.innerHTML = "<p class='text-danger'>Invalid mode selected.</p>";
                }
            } else {
                outputDiv.innerHTML = "<p class='text-danger'>Please input a valid number of hours.</p>";
            }
        }

        function handleModeChange() {
            const mode = document.getElementById("mode").value;
            const rareCheckbox = document.getElementById("rareContainer");

            if (mode === "non-specific") {
                rareCheckbox.style.display = "none";
            } else {
                rareCheckbox.style.display = "block";
            }
        }

        document.getElementById("mode").addEventListener("change", handleModeChange);

        handleModeChange();
    </script>
</body>

</html>