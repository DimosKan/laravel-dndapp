import $ from 'jquery';
import { ajaxRequest } from './lib.js';

const searchInput = $('#search');
const resultsContainer = $('#results-container');
const suggestionsContainer = $('#autocomplete-suggestions');

if (localStorage.getItem('resultsHtml')) {
    searchInput.val(localStorage.getItem('searchText'));
    resultsContainer.html(localStorage.getItem('resultsHtml'));
}

const savedType = localStorage.getItem('searchType');
if (savedType) {
    $(`input[name="type"][value="${savedType}"]`).prop('checked', true);
}


$('input[name="type"]').on('change', function () {
    localStorage.setItem('searchType', $(this).val());
});


let timer;
searchInput.on('keyup', async function (event) {
    let inputElement = this;
    clearTimeout(timer);

    if (event.which === 32) {
        const query = $(inputElement).val();
        const type = $('input[name="type"]:checked').val();
        if (query.trim() === '') {
            const searchResult = await ajaxRequest('/search', 'GET', { query, type });
            let content = '<div class="card">';
            searchResult.forEach(result => {
                content += `<div class="autocomplete-suggestion" data-url="${result.url}">${result.name}</div>`;
            });
            content += '</div>';
            suggestionsContainer.html(content).show();
        }
        return;
    }

    timer = setTimeout(() => {
        (async function () {
            const query = $(inputElement).val();
            const type = $('input[name="type"]:checked').val();
            if (query && query.length > 2) {
                const searchResult = await ajaxRequest('/search', 'GET', { query, type });
                let suggestions = '';
                searchResult.forEach(result => {
                    suggestions += `<div class="autocomplete-suggestion" data-url="${result.url}">${result.name}</div>`;
                });
                suggestionsContainer.html(suggestions).show();
            } else {
                suggestionsContainer.hide();
            }
        })();
    }, 300);
});


//Show the results when clicking an entry
$(document).on('click', '.autocomplete-suggestion', async function () {
    const searchInput = $('#search');
    const query = searchInput.val();
    
    if (query.trim() === '') {
        searchInput.val('');
    }
    const url = $(this).data('url');
    const searchResult = await ajaxRequest('/details', 'GET', { url })

    let content = '<div class="card">';
    if (searchResult.image) {
        content += `<img src="https://www.dnd5eapi.co${searchResult.image}" class="monster-image" alt="${searchResult.name}">`;
    }
    if (searchResult.name) content += `<h2>${searchResult.name}</h2>`;
    if (searchResult.rarity) content += `<h4>${searchResult.rarity.name}</h4>`;
    if (searchResult.class && searchResult.class.name) content += `<p>Class: ${searchResult.class.name}</p>`;
    if (searchResult.level) content += `<p>Level: ${searchResult.level}</p>`;
    if (searchResult.desc) content += `<p>Description: ${searchResult.desc.join('<br>')}</p>`;

    if (searchResult.size) content += `<p>Size: ${searchResult.size}</p>`;
    if (searchResult.type) content += `<p>Type: ${searchResult.type}</p>`;
    if (searchResult.alignment) content += `<p>Alignment: ${searchResult.alignment}</p>`;
    if (searchResult.hit_points) content += `<p>Hit Points: ${searchResult.hit_points}</p>`;
    if (searchResult.speed) content += `<p>Speed: ${Object.entries(searchResult.speed).map(([k, v]) => `${k}: ${v}`).join(', ')}</p>`;
    if (searchResult.proficiencies) {
        content += `<p>Proficiencies: ${searchResult.proficiencies.map(p => `${p.proficiency.name}: ${p.value}`).join(', ')}</p>`;
    }
    if (searchResult.senses) content += `<p>Senses: ${Object.entries(searchResult.senses).map(([k, v]) => `${k}: ${v}`).join(', ')}</p>`;
    if (searchResult.languages) content += `<p>Languages: ${searchResult.languages}</p>`;
    if (searchResult.challenge_rating) content += `<p>Challenge Rating: ${searchResult.challenge_rating}</p>`;
    if (searchResult.special_abilities) {
        content += `<h3>Special Abilities</h3>`;
        searchResult.special_abilities.forEach(sa => {
            content += `<p>${sa.name}: ${sa.desc}</p>`;
        });
    }
    if (searchResult.actions) {
        content += `<h3>Actions</h3>`;
        searchResult.actions.forEach(action => {
            content += `<p>${action.name}: ${action.desc}</p>`;
        });
    }

    if (searchResult.range) content += `<p>Range: ${searchResult.range}</p>`;
    if (searchResult.components) content += `<p>Components: ${searchResult.components.join(', ')}</p>`;
    if (searchResult.duration) content += `<p>Duration: ${searchResult.duration}</p>`;
    if (searchResult.casting_time) content += `<p>Casting Time: ${searchResult.casting_time}</p>`;
    if (searchResult.damage && searchResult.damage.damage_at_character_level) {
        content += `<p>Damage: ${Object.entries(searchResult.damage.damage_at_character_level).map(([level, damage]) => `Level ${level}: ${damage}`).join(', ')}</p>`;
    }
    if (searchResult.school && searchResult.school.name) content += `<p>School: ${searchResult.school.name}</p>`;

    content += '</div>';
    resultsContainer.html(content);
    suggestionsContainer.hide();

    localStorage.setItem('searchText', searchInput.val());
    localStorage.setItem('resultsHtml', resultsContainer.html());
});