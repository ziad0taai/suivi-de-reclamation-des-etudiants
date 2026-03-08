fetch("stats.php")

.then(res=>res.json())

.then(data=>{

const ctx=document.getElementById("chart")

new Chart(ctx,{

type:"bar",

data:{

labels:["Total","En attente","Traité"],

datasets:[{

label:"Reclamations",

data:[data.total,data.pending,data.resolved]

}]

}

})

})