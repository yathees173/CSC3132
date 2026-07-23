function filterCategory(cat) {
    var rows = document.getElementById("resTable").rows;

    for (var i = 1; i < rows.length; i++) {
        var cell = rows[i].cells[4].innerHTML;

        if (cat == "All" || cell == cat)
            rows[i].style.display = "";
        else
            rows[i].style.display = "none";
    }
}
