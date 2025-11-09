import $ from 'jquery';

import {ajaxRequest, fetchOwnerStatus, fetchModStatus, campaignId } from './lib.js';
import {updateRowHighlight, currentRound, currentRow, setCurrentRow, saveState} from './roundCounterFunctions.js'
import {refreshGrid} from './characterGridFunctions.js'

export const searchInput = $('#name');
export const hpInput = $('#hp');
export const initInput = $('#init');

(async function loadAddCharacterForm(){
    const isOwner =  await fetchOwnerStatus();
    const  isMod =  await fetchModStatus();
    if (isOwner == 1 || isMod == 1) {
        $("#add-character-form").append(`
                        <div class="form-group col-md-4">
                            <label for="name">Name:</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <div id="results-container" class="results-container"></div>

                        </div>
                        <div class="form-group col-md-4">
                            <label for="hp">HP:</label>
                            <input type="text" name="hp" id="hp" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="init">Init:</label>
                            <input type="text" name="init" id="init" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="button" id="add-character-btn" class="btn btn-primary">Add Character</button>
                            <button id="reset-table" class="btn btn-danger ml-2">Reset Table</button>
                        </div>`
        );
        $("#characterForm").append(
            `
                      <h5 class="text-center">Add Character</h5>
                    <form id="add-character-form" class="row">
                        <div class="form-group col-md-4">
                            <label for="name">Name:</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <div id="results-container" class="results-container"></div>

                        </div>
                        <div class="form-group col-md-4">
                            <label for="hp">HP:</label>
                            <input type="text" name="hp" id="hp" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="init">Init:</label>
                            <input type="text" name="init" id="init" class="form-control" pattern="[0-9]+" title="Please enter numbers only" required>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="button" id="add-character-btn" class="btn btn-primary">Add Character</button>
                            <button id="reset-table" class="btn btn-danger ml-2">Reset Table</button>
                        </div>
                    </form>
                    <h5 class="text-center">Add from Character Sheet</h5>
                    <form id="add-character-form" class="row">
                        <div class="form-group col-md-12 dropdown">
                            <label for="char">Name:</label>
                            <input 
                                type="text" 
                                name="char" 
                                id="char" 
                                class="form-control" 
                                autocomplete="off"
                                placeholder="Search character..." 
                            >
                            <ul id="char-dropdown-menu" class="dropdown-menu w-100">
                            </ul>
                        </div>
                        <div class="col-md-12 text-center mt-3">
                        </div>
                    </form>`
        );
    }
}());

export async function refreshTable() {
    const isOwner = await fetchOwnerStatus();
    const isMod = await fetchModStatus();
        const data = await ajaxRequest(`/campaign/${campaignId}/characters`, 'GET');
        $("#character-table tbody").empty();

        if(isOwner == 1 || isMod == 1){
            if ($("#character-table thead #hpcolumn").length === 0) {
                $("#character-table thead tr").append(`
                    <th class="text-center" id="hpcolumn">HP</th>
                    <th class="text-center">Initiate</th>
                    <th class="text-center" id="hpadjuster">Adjust HP</th>
                    <th class="text-center" id="deletecolumn">Delete</th>
                `);
            }
        }
        $.each(data, function(index, record) {
            let row = `<tr id="row_${record.id}">
                <td>${record.nickname}</td>`;

            if (isOwner == 1 ||isMod == 1) {
                row += `<td class="hp-input" data-id="${record.id}">${record.hp}</td>`;
                row += `<td class="init">${record.initiateroll}</td>`;
            }

            if (isOwner == 1 ||isMod == 1) {
                row += `<td class="adjustment-column">
                    <input type="number" class="hp-adjust-input" min="0" value="0">
                    <button class="hp-adjust-btn btn btn-success" data-id="${record.id}" data-action="add">+</button>
                    <button class="hp-adjust-btn btn btn-warning" data-id="${record.id}" data-action="subtract">-</button>
                </td>
                <td><button class="delete-btn btn btn-danger" data-id="${record.id}">-</button></td>`;
            }

            row += `</tr>`;
            $("#character-table tbody").append(row);
        });

        updateRowHighlight(currentRow);
}


$(document).on("click", "#add-character-btn", async function() {
    const init = $("#init").val();
    const highlightedRow = $("#character-table tbody tr.table-success");
    const rowData = highlightedRow.children("td").map(function() {
        return $(this).text().trim();
    }).get();
    const indexedInit = rowData[2];

    await ajaxRequest(`/campaign/${campaignId}/add-character`, 'POST', {        
        name: $("#name").val(),
        hp: $("#hp").val(),
        init: $("#init").val(),
    });

    refreshTable();
    refreshGrid();
    $("#add-character-form")[0].reset();

    if (init > indexedInit) {
        setCurrentRow(currentRow + 1);
        saveState(currentRow, currentRound);
    }
});


$(document).on("dblclick", ".delete-btn", async function() {
    const recordId = $(this).data("id");
    const row = $(this).closest("tr");
    const rowDataDeleted = row.children("td").map(function() {
        return $(this).text().trim();
    }).get();
    const initiativeValueofDeleted = rowDataDeleted[2];
    const highlightedRow = $("#character-table tbody tr.table-success");
    const rowData = highlightedRow.children("td").map(function() {
        return $(this).text().trim();
    }).get();
    const indexedInit = rowData[2];

    await ajaxRequest(`/campaign/${campaignId}/remove-character/${recordId}`, 'DELETE', $("#add-character-form").serialize());
    refreshTable();
    refreshGrid();
    if (initiativeValueofDeleted > indexedInit) {
        setCurrentRow(currentRow - 1);
        saveState(currentRow, currentRound);
    }
});

$(document).on("click", ".hp-adjust-btn", async function() {
    var recordId = $(this).data("id");
    var action = $(this).data("action");
    var inputField = $(this).closest("td").find(".hp-adjust-input");
    var adjustmentValue = Math.abs(parseInt(inputField.val(), 10)) || 0;

    if (adjustmentValue === 0) {
        return;
    }
    var currentHP = parseInt($("#row_" + recordId + " .hp-input").text(), 10);

    if (action === 'add') {
        currentHP += adjustmentValue;
    } else if (action === 'subtract') {
        currentHP -= adjustmentValue;
    }

    await ajaxRequest(`/campaign/${campaignId}/update-hp/${recordId}`, 'PATCH', {hp: currentHP});
    refreshTable();
    refreshGrid();
    inputField.val(0);
});

$("#reset-table").dblclick(async function() {
    await ajaxRequest(`/campaign/${campaignId}/reset-table`, 'DELETE');
    saveState(null, 1);
    refreshTable();
    refreshGrid();
});


refreshTable();
refreshGrid();