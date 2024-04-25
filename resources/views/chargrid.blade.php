<div class="grid"></div>
<div class="characters"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>



<style>
   .grid{
  border: 2px solid gray;
  display: grid;
  width: fit-content;}
  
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
let gridSize = 8;

// Function to update character position
function updateCharacterPosition(characterId, coords) {
    $.ajax({
        url: "/coords/" + characterId,
        method: 'PATCH',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            newcoords: coords
        },
        success: function(response) {
          refreshGrid();
            //console.log('Character position updated successfully');
        },
        error: function(xhr, status, error) {
            console.error('Error updating character position:', error);
        }
    });
}

// Function to get character positions from the server
function getCharacterPositions() {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: "/coords",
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

// Function to refresh the grid with updated character positions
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
    }).catch(error => {
        console.error('Error getting character positions:', error);
    });
}

refreshGrid();

</script>