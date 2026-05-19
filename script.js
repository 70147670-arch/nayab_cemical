document.getElementById("orderForm")
.addEventListener("submit", function(e){

    e.preventDefault();

    alert("Order Added Successfully");

});
fetch("getOrders.php")
.then(res => res.text())
.then(data => {
    document.getElementById("orders")
    .innerHTML = data;
});