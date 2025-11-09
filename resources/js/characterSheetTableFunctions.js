import $ from 'jquery'
import { ajaxRequest, campaignId  } from './lib.js'

async function loadCharacterSheets() {
    let result = await ajaxRequest(`/charactersheettable/${campaignId}/loadCharacterSheets`, 'GET')

    $('#characterTableBody').empty();
    if (result.length === 0){
        $('#characterTableBody').append(`
            <tr>
                <td>No results found, Make a character sheet by pressing the button</td>
            </tr>
        `); 
    }
    
    result.forEach(characterSheet => {
        $('#characterTableBody').append(`
            <tr data-id="${characterSheet.id}">
                <td>${characterSheet.Title}</td>
                <td>
                    <button class="btn btn-success go-button">Go</button>
                    <button class="btn btn-danger delete-button">Delete</button>
                </td>
            </tr>
        `);
    });
}
loadCharacterSheets()

$('.createnewcharsheet').on('click', function () {
    $('#customModal').fadeIn();
});

async function createNewCharacterSheet(){
    const characterTitle = $('#characterTitleInput').val();

    if (characterTitle === '') {
        alert('Please enter a character title');
        return;
    }

    let characterSheetResult = await ajaxRequest(`/charactersheettable/${campaignId}/createCharacterSheet`,'POST',{Title: characterTitle })
    const newUrl = `/charactersheet/${campaignId}/${characterSheetResult}`;
    window.location.href = newUrl;
    $('#customModal').fadeOut();
}

$('#cancelCharacterBtn').on('click', function () {
    $('#customModal').fadeOut();
    $('#characterTitleInput').val('');
});

$('#createCharacterBtn').on('click', function () {
    createNewCharacterSheet()
});

$(document).on('click', function (e) {
    if ($(e.target).is('#customModal')) {
        $('#customModal').fadeOut();
        $('#characterTitleInput').val('');
    }
});

$(document).on('click', '.go-button', function () {
    const rowId = $(this).closest('tr').data('id');
    const newUrl = `/charactersheet/${campaignId}/${rowId}`;
    window.location.href = newUrl;
});


$(document).on('click', '.delete-button', async function () {
    const rowId = $(this).closest('tr').data('id');
    if (confirm('Are you sure you want to delete this character sheet?')) {
        await ajaxRequest(`/charactersheettable/ ${campaignId}/deleteCharacterSheet`, 'DELETE', { characterSheetId: rowId } );
        loadCharacterSheets();
    }
});