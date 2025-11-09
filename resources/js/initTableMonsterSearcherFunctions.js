import $ from 'jquery';
import {ajaxRequest, campaignId } from './lib.js';
import {searchInput, hpInput, initInput, refreshTable} from './initTableFunctions.js'
const resultsContainer = $('#results-container');



searchInput.on('keyup', function() {
    const query = $(this).val().trim();
    if (query.length > 2) {
        $.ajax({
            url: '/search',
            data: {
                query,
                type: 'monster'
            },
            success: function(results) {
                if (results.length) {
                    let suggestions = '';
                    results.forEach(result => {
                        suggestions += `<div class="autocomplete-suggestion" data-url="${result.url}">${result.name}</div>`;
                    });
                    resultsContainer.html(suggestions).show();
                } else {
                    resultsContainer.html('<div class="autocomplete-suggestion">No results found</div>').show();
                }
            },
            error: function() {
                console.error('Error fetching results');
            }
        });
    } else {
        resultsContainer.hide();
    }

    if (event.which === 32) { // 32 is the keycode for spacebar
        const query = $(this).val();
        const type = "monster";
        if (query.trim() === '') {
            $.ajax({
                url: '/search',
                data: {
                    query,
                    type
                },
                success: function(results) {
                    let content = '<div class="card">';
                    results.forEach(result => {
                        content += `<div class="autocomplete-suggestion" data-url="${result.url}">${result.name}</div>`;
                    });
                    content += '</div>';
                    resultsContainer.html(content).show();
                }
            });
        }
        return;
    }

});

$(document).on('click', '.autocomplete-suggestion', function() {
    const url = $(this).data('url');
    const selectedName = $(this).text();
    resultsContainer.hide();

    $.ajax({
        url: '/details',
        data: {
            url
        },
        success: function(details) {
            hp = details.hit_points;
            dex = details.dexterity
            const jsonPath = '/jsondata/abmod.json';

            fetch(jsonPath)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(jsonData => {
                    if (jsonData.modifiertranslator && dex in jsonData.modifiertranslator) {
                        const dexMod = jsonData.modifiertranslator[dex];
                        const roll = Math.floor(Math.random() * 20) + 1;
                        const result = parseInt(roll) + parseInt(dexMod);
                        initInput.val(result);
                    } else {
                        console.log("Key not found in modifiertranslators.");
                    }
                })
            hpInput.val(hp);
            searchInput.val(selectedName);
        }
    });
});

$(document).click(function(e) {
    if (!$(e.target).closest('#results-container, #name').length) {
        resultsContainer.hide();
    }
});
