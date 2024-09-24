<div class="grid"></div>
<div class="characters"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<style>
   .grid{
  border: 2px solid gray;
  display: grid;
  margin-top:20px;
  width: fit-content;
  z-index: 1000!important;
}
  
.grid .cell{
  align-items: center;
  aspect-ratio: 1 / 1;
  border: 1px solid lightgray;
  display: flex;
  justify-content: center;
  overflow: visible;}
  
.grid .cell:has(.character):hover{
  border-width: 2px;
  box-sizing: border-box;}
  
 .characters{
  border: 2px solid gray;
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
  min-height: 3rem;
  min-width: 6rem;
  padding: 1rem;
  width: fit-content;
  display:none;
  z-index: 1000!important;
} 
  
.character{
  align-items: end;
  background-color: #000000;
  border-radius: 50%;
  color: #ffffff;
  display: flex;
  height: 3rem;
  justify-content: center;
  text-align: center;
  width: 3rem;
}
  
.character .stats{
  background-color: inherit;
  padding: 4px;}

.character p{
  font-size: .66rem;
  margin: 0;
  white-space: nowrap;}

</style>

</style>

<script>
const url = window.location.pathname;
const campaignId = url.split('/').pop();

let gridSize = 10;

function updateCharacterPosition(characterId, coords) {
    $.ajax({
        url: "/coords/"+ campaignId +"/update-coords/"+ characterId,
        method: 'PATCH',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            newcoords: coords
        },
        success: function(response) {
          refreshGrid();
        },
        error: function(xhr, status, error) {
            console.error('Error updating character position:', error);
        }
    });
}

function getCharacterPositions() {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: "/coords/"+campaignId,
            method: 'GET',
            success: function(response) {
                resolve(response);
            },
            error: function(xhr, status, error) {
                reject(error);
            }
        });
    });
}

function refreshGrid() {
    getCharacterPositions().then(characterjson => {
        $('.grid').empty().css(`grid-template-columns`, `repeat(${gridSize}, 4rem)`)
            .html([...Array(gridSize**2)].map((i, j) => {
                let cellContent = '';
                characterjson.forEach(character => {
                    let [x, y] = character.coords.split(',');
                    if (parseInt(x) === j % gridSize && parseInt(y) === Math.floor(j / gridSize)) {
                        cellContent += `<div class="character"><div class="stats" id="${character.id}"><p>${character.nickname}</p><p>hp: ${character.hp}</p></div></div>`;
                    }
                });
                return `<div class="cell">${cellContent}</div>`;
            }).join(''));
        if (window.isOwner ==1 || window.isMod == 1){
            $('.grid .cell').sortable({
                connectWith: '.characters, .grid .cell',
                cursor: 'grabbing',
                receive: (e, ui) => {
                    if(ui.item.parent().hasClass('cell')) {
                        let $cell = $(e.target),
                            $character = ui.item,
                            coords = [$cell.index() % gridSize, Math.floor($cell.index() / gridSize)];
                        coords = coords.toString();
                        let characterId = $character.find('.stats').attr('id');
                        updateCharacterPosition(characterId, coords);
                    }
                }
            });
    }
    }).catch(error => {
        console.error('Error', error);
    });
}

refreshGrid();

</script>