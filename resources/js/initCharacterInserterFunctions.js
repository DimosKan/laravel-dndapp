import $ from 'jquery';
import {ajaxRequest, campaignId } from './lib.js';

$(document).on("click", function (e) {
    if (!$(e.target).closest(".dropdown").length) {
        $("#char-dropdown-menu").removeClass("show");
    }
});

$(document).on("input focus", "#char", async function () {
    $("#char-dropdown-menu").addClass("show");
    let characterResults = await ajaxRequest(`/charactersheettable/${campaignId}/loadCharacterSheets`, 'GET');
    
    let characterSheets = "";
    if (characterResults && characterResults.length > 0) {
        characterResults.forEach(queryResult => {
            characterSheets += `<li><a class="dropdown-item" data-url="${queryResult.id}">${queryResult.Title}</a></li>`;
        });

        $("#char-dropdown-menu").html(characterSheets);
    } else {
        $("#char-dropdown-menu").html('<li class="dropdown-item text-muted">No results found</li>');
    }
});

$(document).on("click", "#char-dropdown-menu .dropdown-item", async function () {
    let characterSheetId = $(this).data("url"); 
    $("#char").val($(this).text());
    let characterResults = await ajaxRequest(`/charactersheettable/${campaignId}/getCharacterSheet?characterSheetId=${characterSheetId}`, 'GET' )
    const characterStats = JSON.parse(characterResults.jsondirectory);
    $("#name").val(characterStats.charname);
    $("#hp").val(characterStats.temporaryhp);
    $("#init").val(((characterStats.ability.dex - 10)/2)+ Math.floor(Math.random() * 20) + 1)
    $("#char-dropdown-menu").removeClass("show");
});