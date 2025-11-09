import $ from 'jquery';
import {ajaxRequest,fetchOwnerStatus, fetchModStatus, campaignId } from './lib.js';

export let currentRound = 0;
export let currentRow = 0;

export function setCurrentRow(newRow) {
    currentRow = newRow;
}

(function loadControlButtons(){
    let isAdmin =  fetchOwnerStatus();
    let isMod =  fetchModStatus();
    if (isAdmin == 1 || isMod == 1){
        $("#roundHighlighter").append(`
            <p class="roundcounter"></p>
            <div id="roundManagingButtons">
                <button id="start-encounter" class="btn btn-success">Start Encounter</button>
                <button id="prev" class="btn btn-primary" disabled>Previous</button>
                <button id="next" class="btn btn-primary" disabled>Next</button>
                <button id="end-encounter" class="btn btn-danger" disabled>End Encounter</button>
            </div>
        `);
    }
}())
export function updateRowHighlight(rowIndex) {
    $("#character-table tbody tr").removeClass("table-success");
    $(`#character-table tbody tr:eq(${rowIndex})`).addClass("table-success");
}


export function saveState(index, round) {
    console.log(index,round)
    ajaxRequest(`/roundcounter/${campaignId}/update`,'PATCH',{newIndex: index, newRound: round});
}

async function getState() {

    let state = await ajaxRequest( `/roundcounter/${campaignId}/get`,'GET');
    if (state) {
        currentRound = state.inittableround;
        currentRow = state.inittableindex;
        $('.roundcounter').text('Round: ' + currentRound)
        updateRowHighlight(currentRow);
        currentRow === null ? enableButtons(false) : enableButtons(true);
    }
}

function enableButtons(enable) {
    $('#next, #prev, #end-encounter').prop('disabled', !enable);
    $('#start-encounter').prop('disabled', enable);
}

$('#start-encounter').click(function() {
    currentRound = 1;
    currentRow = 0;
    $('.roundcounter').text('Round: ' + currentRound)
    updateRowHighlight(currentRow);
    enableButtons(true);
    $(this).prop('disabled', true);
});

$('#next').click(function() {
    const totalRows = $("#character-table tbody tr").length;

    if (currentRow === totalRows - 1) {
        currentRow = 0;
        currentRound++;
        $('.roundcounter').text('Round: ' + currentRound)

    } else {
        currentRow++;
    }
    updateRowHighlight(currentRow);
    saveState(currentRow, currentRound);
});

$('#prev').click(function() {
    const totalRows = $("#character-table tbody tr").length;

    if (currentRow === 0) {
        if (currentRound > 1) {
            currentRow = totalRows - 1;
            currentRound--;
            $('.roundcounter').text('Round: ' + currentRound)
        }
    } else {
        currentRow--;
    }
    updateRowHighlight(currentRow);
    saveState(currentRow, currentRound);
});

$('#end-encounter').click(function() {
    currentRound = 0;
    currentRow = 0;
    $('.roundcounter').text('Round: ' + currentRound)
    $("#character-table tbody tr").removeClass("table-success");
    enableButtons(false);
    $('#start-encounter').prop('disabled', false);
    saveState(null, 1);
});

getState()