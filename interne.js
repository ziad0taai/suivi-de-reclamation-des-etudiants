document.querySelector("form").addEventListener("submit", function(event){

event.preventDefault()

let name = document.querySelector("input").value
let description = document.querySelector("textarea").value

if(name === "" || description === "")
{

alert("Veuillez remplir tous les champs")

}
else
{

alert("Réclamation envoyée à l'administration")

}

})