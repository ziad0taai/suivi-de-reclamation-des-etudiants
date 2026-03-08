document.querySelector("form").addEventListener("submit", function(event){

event.preventDefault()

let username = document.querySelector("input[type='text']").value
let password = document.querySelector("input[type='password']").value

if(username === "" || password === "")
{
alert("Veuillez remplir tous les champs")
}
else
{
alert("Connexion réussie")
window.location.href = "choice.html"
}

})