import $ from 'jquery';
import Sortable from 'sortablejs';

import {ajaxRequest, fetchOwnerStatus, fetchModStatus, campaignId } from './lib.js';

let gridSize = 10;

async function updateCharacterPosition(characterId, coords) {
    await ajaxRequest(`/coords/${campaignId}/update-coords/${characterId}`,'PATCH',{newcoords: coords});
    refreshGrid();
}

async function getCharacterPositions() {
    let positionResponse = await ajaxRequest(`/coords/${campaignId}`,'GET');
    return positionResponse;
}

export async function refreshGrid() {
    const isOwner = await fetchOwnerStatus();
    const isMod = await fetchModStatus();

    try {
        const characterjson = await getCharacterPositions();

        const gridContainer = document.querySelector('.grid');
        gridContainer.innerHTML = '';  
        gridContainer.style.gridTemplateColumns = `repeat(${gridSize}, 3.7rem)`;

        for (let j = 0; j < gridSize ** 2; j++) {
            const cell = document.createElement('div');
            cell.classList.add('cell');

            characterjson.forEach(character => {
                let [x, y] = character.coords.split(',');
                if (parseInt(x) === j % gridSize && parseInt(y) === Math.floor(j / gridSize)) {
                    let characterDiv = document.createElement('div');
                    characterDiv.classList.add('character');
                    characterDiv.innerHTML = `
                        <div class="stats" id="${character.id}">
                            <p>${character.nickname}</p>
                            ${isOwner ? `<p>hp: ${character.hp}</p>` : ""}
                        </div>
                    `;
                    cell.appendChild(characterDiv);
                }
            });

            gridContainer.appendChild(cell);
        }

        document.querySelectorAll('.grid .cell').forEach(cell => {
            if (isOwner || isMod){
            new Sortable(cell, {
                group: 'shared',
                animation: 150,
                ghostClass: 'dragging',
                onEnd: (event) => {
                    const draggedElement = event.item;
                    const targetCell = event.to;
                    const cellIndex = [...targetCell.parentNode.children].indexOf(targetCell);
                    const coords = [cellIndex % gridSize, Math.floor(cellIndex / gridSize)].toString();
                    const characterId = draggedElement.querySelector('.stats').id;
                    updateCharacterPosition(characterId, coords);
                }
            });
        }
        });

    } catch (error) {
        console.error('Error:', error);
    }
}

