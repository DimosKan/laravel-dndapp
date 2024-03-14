<!DOCTYPE html>
<html>

<head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body>
  <form>
    <label for="class">Class:</label>
    <select name="class" id="class"></select>
    <label for="race">Race:</label>
    <select name="race" id="race"></select>
    <label for="alignment">Alignment:</label>
    <select name="alignment" id="alignment"></select>
  </form>
</body>

</html>

<script>
$(document).ready(function() {
  // The things we want to get
  const fetchItems = [{
      "endpoint": "/classes",
      "id": "#class"
    },
    {
      "endpoint": "/races",
      "id": "#race"
    },
    {
      "endpoint": "/alignments",
      "id": "#alignment"
    }
  ];
  // For each category to fetch
  $.each(fetchItems, function(i, item) {
    // Get the data
    $.get("https://www.dnd5eapi.co/api" + item.endpoint, function(data) {
        
      // For each row in the data
      $.each(data.results, function(j, row) {
        // Create a new option in the corresponding <select>
        $(item.id).append($("<option>", {
          value: row.index,
          text: row.name
        }));
      });
    });
  });
});


</script>
