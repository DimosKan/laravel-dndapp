<!DOCTYPE html>
<html lang="en">
<head>
    <title>DnD5e Searcher</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .autocomplete-suggestions {
            border: 1px solid #e4e4e4;
            max-height: 200px;
            overflow-y: auto;
            background: #fff;
            z-index: 1000;
            position: absolute;
        }

        .autocomplete-suggestion {
            padding: 10px;
            cursor: pointer;
        }

        .autocomplete-suggestion:hover {
            background-color: #e4e4e4;
        }

        .results-container {
            margin-top: 20px;
            position: relative;
        }

        .card {
            border: 1px solid #e4e4e4;
            padding: 20px;
            margin-bottom: 20px;
        }

        .monster-image {
            position: absolute;
            top: 0;
            right: 0;
            max-width: 150px;
            max-height: 150px;
        }

        .form-group{
            color:white;
        }
        .autocomplete-suggestions{
            display:none;
            margin-top:-12px;
        }
    </style>
</head>
<body>
    @include('navbar')
    @include('menu')
    <div class="container mt-5">
        <h1 class="text-center">DnD5e Searcher</h1>
        <div class="form-group">
            <input type="text" id="search" class="form-control" placeholder="Search..." autocomplete="off">
        </div>
        <div id="autocomplete-suggestions" class="autocomplete-suggestions"></div>
        <div class="form-group">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="class" id="class">
                <label class="form-check-label" for="class">Class</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="monster" id="monster">
                <label class="form-check-label" for="monster">Monster</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="spells" id="spells" checked>
                <label class="form-check-label" for="spells">Spells</label>
            </div>
        </div>
        <div id="results-container" class="results-container"></div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const searchInput = $('#search');
    const resultsContainer = $('#results-container');
    const suggestionsContainer = $('#autocomplete-suggestions');

    if (localStorage.getItem('searchText')) {
        searchInput.val(localStorage.getItem('searchText'));
        resultsContainer.html(localStorage.getItem('resultsHtml'));
    }

    let timer;
    searchInput.on('keyup', function(event) {
        clearTimeout(timer);

        // Handle spacebar key event
        if (event.which === 32) { // 32 is the keycode for spacebar
            const query = $(this).val();
            const type = $('input[name="type"]:checked').val();
            if (query.trim() === '') { // Check if the input is empty
                $.ajax({
                    url: '/search',
                    data: { query, type },
                    success: function(results) {
                        let content = '<div class="card">';
                        results.forEach(result => {
                            content += `<div class="autocomplete-suggestion" data-url="${result.url}">${result.name}</div>`;
                        });
                        content += '</div>';
                        suggestionsContainer.html(content).show();
                    }
                });
            }
            return; // Prevent further processing for spacebar
        }

        timer = setTimeout(() => {
            const query = $(this).val();
            const type = $('input[name="type"]:checked').val();
            if (query.length > 2) {
                $.ajax({
                    url: '/search',
                    data: { query, type },
                    success: function(results) {
                        let suggestions = '';
                        results.forEach(result => {
                            suggestions += `<div class="autocomplete-suggestion" data-url="${result.url}">${result.name}</div>`;
                        });
                        suggestionsContainer.html(suggestions).show();
                    }
                });
            } else {
                suggestionsContainer.hide();
            }
        }, 300);
    });

    $(document).on('click', '.autocomplete-suggestion', function() {
        const url = $(this).data('url');
        $.ajax({
            url: '/details',
            data: { url },
            success: function(details) {
                let content = '<div class="card">';
                if (details.image) {
                    content += `<img src="https://www.dnd5eapi.co${details.image}" class="monster-image" alt="${details.name}">`;
                }
                if (details.name) content += `<h2>${details.name}</h2>`;
                if (details.class && details.class.name) content += `<p>Class: ${details.class.name}</p>`;
                if (details.level) content += `<p>Level: ${details.level}</p>`;
                if (details.desc) content += `<p>Description: ${details.desc.join('<br>')}</p>`;

                if (details.size) content += `<p>Size: ${details.size}</p>`;
                if (details.type) content += `<p>Type: ${details.type}</p>`;
                if (details.alignment) content += `<p>Alignment: ${details.alignment}</p>`;
                if (details.hit_points) content += `<p>Hit Points: ${details.hit_points}</p>`;
                if (details.speed) content += `<p>Speed: ${Object.entries(details.speed).map(([k, v]) => `${k}: ${v}`).join(', ')}</p>`;
                if (details.proficiencies) {
                    content += `<p>Proficiencies: ${details.proficiencies.map(p => `${p.proficiency.name}: ${p.value}`).join(', ')}</p>`;
                }
                if (details.senses) content += `<p>Senses: ${Object.entries(details.senses).map(([k, v]) => `${k}: ${v}`).join(', ')}</p>`;
                if (details.languages) content += `<p>Languages: ${details.languages}</p>`;
                if (details.challenge_rating) content += `<p>Challenge Rating: ${details.challenge_rating}</p>`;
                if (details.special_abilities) {
                    content += `<h3>Special Abilities</h3>`;
                    details.special_abilities.forEach(sa => {
                        content += `<p>${sa.name}: ${sa.desc}</p>`;
                    });
                }
                if (details.actions) {
                    content += `<h3>Actions</h3>`;
                    details.actions.forEach(action => {
                        content += `<p>${action.name}: ${action.desc}</p>`;
                    });
                }

                if (details.range) content += `<p>Range: ${details.range}</p>`;
                if (details.components) content += `<p>Components: ${details.components.join(', ')}</p>`;
                if (details.duration) content += `<p>Duration: ${details.duration}</p>`;
                if (details.casting_time) content += `<p>Casting Time: ${details.casting_time}</p>`;
                if (details.damage && details.damage.damage_at_character_level) {
                    content += `<p>Damage: ${Object.entries(details.damage.damage_at_character_level).map(([level, damage]) => `Level ${level}: ${damage}`).join(', ')}</p>`;
                }
                if (details.school && details.school.name) content += `<p>School: ${details.school.name}</p>`;

                content += '</div>';
                resultsContainer.html(content);
                suggestionsContainer.hide();

                localStorage.setItem('searchText', searchInput.val());
                localStorage.setItem('resultsHtml', resultsContainer.html());
            }
        });
    });
});
</script>

</body>
</html>
