import $ from 'jquery';
const commonFlowers = ["Peacebloom", "Silverleaf", "Earthroot", "Mageroyal", "Briarthorn", "Stranglekelp", "Bruiseweed", "Grave Moss (if near graveyard)", "Wild Steelbloom", "Kingsblood", "Argyrius' whisker", "Liferoot", "Fadeleaf", "Goldthorn", "Dragon's Teeth", "Firebloom", "Sungrass", "Blidweed", "Ghost Mushroom", "Heritel's tears", "Golden Sansam", "Mountain Silversage", "Sorrowmoss", "Icecap"];
const rareFlowers = ["Purple Lotus", "Dreamfoil", "Black Lotus", "Fel Lotus"];

function rollDice(sides) {
    return Math.floor(Math.random() * sides) + 1;
}

$("#instrumentSubmit").click(()=>{
    calculateGold()
})

$("#herbalismSubmit").click(()=>{
    herbalismSubmit()
})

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
        let herbArray = roll < 4 ? commonFlowers : rareFlowers; 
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

function herbalismSubmit() {
    const hours = parseInt($("#hours").val());
    const mode = $("#mode").val();
    const outputDiv = $("#herbalismOutput");
    const rare = $("#rareContainer input").prop("checked");
    
    if (!isNaN(hours) && hours > 0) {
        let results = {};
        let total;
        if (mode === "specific") {
            if (rare) {
                total = specificMode(hours, true);
            } else {
                total = specificMode(hours, false);
            }
            outputDiv.html(`<p class="text-success">In specific mode, you found <strong>${total}</strong> of the specific herb.</p>`);
        } else if (mode === "non-specific") {
            results = nonSpecificMode(hours);
            let output = "<p class='text-success'>In non-specific mode, you found:</p>";
            for (const herb in results) {
                output += `<p><strong>${results[herb]}</strong> ${herb}</p>`;
            }
            outputDiv.html(output);
        } else {
            outputDiv.html("<p class='text-danger'>Invalid mode selected.</p>");
        }
    } else {
        outputDiv.html("<p class='text-danger'>Please input a valid number of hours.</p>");
    }
}

function handleModeChange() {
    const mode = $("#mode").val();
    const rareCheckbox = $("#rareContainer");

    if (mode === "non-specific") {
        rareCheckbox.hide();
    } else {
        rareCheckbox.show();
    }
}

$("#mode").on("change", handleModeChange);

handleModeChange();

function calculateGold() {
    const hourOrMinutes = $("#measure").val();
    let minutes = 0;

    if (hourOrMinutes === "hours") {
          minutes = parseInt($("#minutes").val() * 60);
    } else if (hourOrMinutes === "minutes") {
          minutes = parseInt($("#minutes").val());
    }

    const outputDiv = $("#violinOutput");

    if (isNaN(minutes) || minutes <= 0) {
        outputDiv.html("<p class='text-danger'>Please input a valid number of minutes or hours.</p>");
        return;
    }

    let hours = 0;
    if (hourOrMinutes === "hours") {
         hours = Math.floor(minutes);
    } else if (hourOrMinutes === "minutes") {
         hours = Math.floor(minutes / 60);
    }

    const fiveMinuteBlocks = Math.floor(minutes / 5);
    let copperSum = 0;
    let noblesCount = 0;

    for (let i = 0; i < fiveMinuteBlocks; i++) {
        copperSum += rollDice(6) * 10;

        if (rollDice(20) === 20) {
            noblesCount++;
        }
    }

    const bonusRoll = rollDice(20);
    let bonusPercentage = 0;

    if (bonusRoll >= 1 && bonusRoll <= 5) {
        bonusPercentage = 0.2;
    } else if (bonusRoll >= 6 && bonusRoll <= 10) {
        bonusPercentage = 0.3;
    } else if (bonusRoll >= 11 && bonusRoll <= 20) {
        bonusPercentage = 0.5;
    }

    copperSum += copperSum * bonusPercentage;
    copperSum += noblesCount * 100; // 5 golds * 100 (to convert to copper)
    const goldPieces = Math.floor(copperSum / 100);
    const silverPieces = Math.floor((copperSum % 100) / 10);
    const copperPieces = Math.round(copperSum % 10);

    let resultHTML = '';
    if (hourOrMinutes === "hours") {
        resultHTML = `
            <p class="text-success">After playing for ${minutes / 60} hours, you earned:</p>
            <p><strong>${goldPieces}</strong> Gold Pieces</p>
            <p><strong>${silverPieces}</strong> Silver Pieces</p>
            <p><strong>${copperPieces}</strong> Copper Pieces</p>
            <p>Encountered <strong>${noblesCount}</strong> nobles.</p>
        `;
    } else if (hourOrMinutes === "minutes") {
        resultHTML = `
            <p class="text-success">After playing for ${hours} hours and ${minutes % 60} minutes, you earned:</p>
            <p><strong>${goldPieces}</strong> Gold Pieces</p>
            <p><strong>${silverPieces}</strong> Silver Pieces</p>
            <p><strong>${copperPieces}</strong> Copper Pieces</p>
            <p>Encountered <strong>${noblesCount}</strong> nobles.</p>
        `;
    }

    outputDiv.html(resultHTML);
}
