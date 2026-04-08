<?php include 'header.php'; ?>

<input type="text" id="search" class="form-control" placeholder="Search course...">

<div id="result"></div>

<script>
function loadData(q=""){
    fetch("ajax/search.php?q=" + q)
    .then(res => res.text())
    .then(data => {
        document.getElementById("result").innerHTML = data;
    });
}

// load semua data mula-mula
loadData();

// bila user type
document.getElementById("search").onkeyup = function(){
    loadData(this.value);
}
</script>

<?php include 'footer.php'; ?>