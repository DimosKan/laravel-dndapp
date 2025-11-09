import './bootstrap';  
import $ from 'jquery'
import {ajaxRequest} from './lib.js'


const urlParts = window.location.pathname.split('/');
const campaignId = urlParts[2];
const characterSheetId = urlParts[3];

console.log(campaignId);
console.log(characterSheetId);



$(document).on('click', '#inspiration', function() {
    const currentValue = $(this).val() === "true";
    $(this).val(!currentValue);
    if ($(this).val() === "true") {
        $(this).css('background-color', 'black');
    } else {
        $(this).css('background-color', '');
    }
});

$('#str, #cha, #dex, #con, #wis, #int').on('input', function() {
    recalculateModifiers();
});


function recalculateModifiers(){
            const str = $('#str').val()
            const cha = $('#cha').val()
            const dex = $('#dex').val()
            const con = $('#con').val()
            const wis = $('#wis').val()
            const int = $('#int').val()

            $("input[name=Strengthmod]"). val(calculateMod(str));
            $("input[name=Dexteritymod]"). val(calculateMod(dex));
            $("input[name=Constitutionmod]"). val(calculateMod(con));
            $("input[name=Wisdommod]"). val(calculateMod(wis));
            $("input[name=Intelligencemod]"). val(calculateMod(int));
            $("input[name=Charismamod]"). val(calculateMod(cha));
            $("input[name=passiveperception]"). val(calculateMod(wis) + 10);
            $("input[name=initiative]"). val(calculateMod(dex));
        }


        function calculateMod(value) {
        const num = parseInt(value, 10) || 0;
        return Math.floor((num - 10) / 2);
    }

    function updateModifiers() {
        const profBonus = parseInt($("#profbonus").val(), 10) || 0;


        $("#savingthrows input[type='checkbox'], #skills input[type='checkbox']").each(function () {
            const checkbox = $(this);
            const listItem = checkbox.closest("li"); 
            const abilityInput = listItem.find("input[type='text']").first();
            const abilityClass = abilityInput.attr("class");
            const abilityValue = $(`#${abilityClass}`).val(); 

            if (checkbox.is(":checked")) {
                const modifier = calculateMod(abilityValue) + profBonus;
                abilityInput.val(modifier);
            } else {
                abilityInput.val(calculateMod(abilityValue));
            }
        });
    }

    $("#savingthrows input[type='checkbox'], #skills input[type='checkbox']").on("change", function () {
        updateModifiers();
    });

    $("#str, #dex, #con, #wis, #int, #cha, #profbonus").on("input", function () {
        updateModifiers();
    });

    updateModifiers();
    

    (async function() {
            const characterSheetData = await ajaxRequest(`/charactersheettable/${campaignId}/getCharacterSheet`, 'GET', {
                characterSheetId: characterSheetId
            });
    
            const jsonObject = JSON.parse(characterSheetData.jsondirectory);
    
            function populateFields(characterSheetData, parentKey = '') {
                for (const [key, value] of Object.entries(characterSheetData)) {
                    const fieldId = parentKey ? `${key}` : key;
    
                    if (typeof value === 'object' && !Array.isArray(value) && value !== null) {
                        populateFields(value, fieldId);
                    } else {
                        const input = document.getElementById(fieldId);
                        if (input) {
                            input.value = value;
                        } else {
                            console.warn(`No input field found for key: ${fieldId}`);
                        }
                    }
                }
            }
    
            populateFields(jsonObject);
    
            const successCount = jsonObject.deathsaves?.suc || 0;
            const failureCount = jsonObject.deathsaves?.fail || 0;
    
            $('#suc input[type="checkbox"]').each(function(index) {
                $(this).prop('checked', index < successCount);
            });
    
            $('#fail input[type="checkbox"]').each(function(index) {
                $(this).prop('checked', index < failureCount);
            });
    
            const savingThrows = jsonObject.savingthrows || ''; 
            const stindexesToCheck = savingThrows.split(',').map(Number);
    
            $('#savingthrows input[type="checkbox"]').each(function(index) {
                $(this).prop('checked', stindexesToCheck.includes(index));
            });
    
            const skills = jsonObject.skills || ''; 
            const skindexesToCheck = skills.split(',').map(Number);
    
            $('#skills input[type="checkbox"]').each(function(index) {
                $(this).prop('checked', skindexesToCheck.includes(index));
            });
    
            if ($('#inspiration').val() === "true") {
                $('#inspiration').css('background-color', 'black');
            } else {
                $('#inspiration').css('background-color', '');
            }
    
            recalculateModifiers();
            updateModifiers();
    })();
    


//UPDATE CHARACTER SHEET
setInterval(function() {
    const inputs = {};
    $("form :input[id]").each(function() {
        const id = $(this).attr("id");
        inputs[id] = $(`#${id}`).val();
    });

    const savingThrowCheckedIndices = [];
    $('#savingthrows input[type="checkbox"]').each(function(index) {
        if ($(this).is(':checked')) {
            savingThrowCheckedIndices.push(index);
        }
    });

    const skillsCheckedIndices = [];
    $('#skills input[type="checkbox"]').each(function(index) {
        if ($(this).is(':checked')) {
            skillsCheckedIndices.push(index);
        }
    });

    const successCount = $('#suc input[type="checkbox"]:checked').length;
    const failureCount = $('#fail input[type="checkbox"]:checked').length;


    const jsonObject = {
        charname: inputs.charname,
        class: inputs.class,
        level: inputs.level,
        playername: inputs.playername,
        race: inputs.race,
        bg: inputs.bg,
        alignment: inputs.alignment,
        experiencepoints: parseInt(inputs.experiencepoints),
        inspiration: inputs.inspiration,
        profbonus: parseInt(inputs.profbonus),
        savingthrows: savingThrowCheckedIndices.join(','),
        skills: skillsCheckedIndices.join(','),
        ability: {
            str: parseInt(inputs.str),
            dex: parseInt(inputs.dex),
            con: parseInt(inputs.con),
            wis: parseInt(inputs.wis),
            int: parseInt(inputs.int),
            cha: parseInt(inputs.cha),
        },
        ac: parseInt(inputs.ac),
        speed: parseInt(inputs.speed),
        hpmaximum: parseInt(inputs.hpmaximum),
        currenthitpoints: parseInt(inputs.currenthitpoints),
        temporaryhp: parseInt(inputs.temporaryhp),
        personality: inputs.personality,
        ideals: inputs.ideals,
        bonds: inputs.bonds,
        flaws: inputs.flaws,
        featuresandtraits: inputs.featuresandtraits,
        moneybalance: {
            pp: parseInt(inputs.pp),
            gp: parseInt(inputs.gp),
            ep: parseInt(inputs.ep),
            sp: parseInt(inputs.sp),
            cp: parseInt(inputs.cp),
            equipment: parseInt(inputs.equipment),
        },
        equipment: inputs.equipment,
        proficienciesnlanguages: inputs.proficienciesnlanguages,
        deathsaves: {
            suc: parseInt(successCount),
            fail: parseInt(failureCount),
        },
        totalhd: inputs.totalhd,
        remaininghd: inputs.remaininghd,
        attacksnspellcasting: {
            name1: inputs.name1,
            atkbonus1: inputs.atkbonus1,
            damagetype1: inputs.damagetype1,
            name2: inputs.name2,
            atkbonus2: inputs.atkbonus2,
            damagetype2: inputs.damagetype2,
            name3: inputs.name3,
            atkbonus3: inputs.atkbonus3,
            damagetype3: inputs.damagetype3,
            attackworkspacenotes: inputs.attackworkspacenotes,
        },
    };
    const urlParts = window.location.pathname.split('/');
    const campaignId = urlParts[urlParts.length - 2];
    const characterSheetId = urlParts[urlParts.length - 1];
     ajaxRequest(`/charactersheettable/${campaignId}/updateCharacterSheet` , 'POST',
        {
                characterSheetId: characterSheetId,
                jsonstructure: jsonObject,
             });
}, 2000);
