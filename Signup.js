document.querySelector("form").addEventListener("submit", function(event){

event.preventDefault()

let username = document.querySelector("input[type='text']").value
let email = document.querySelector("input[type='email']").value
let password = document.querySelector("input[type='password']").value

if(username === "" || email === "" || password === "")
{
alert("Veuillez remplir tous les champs")
}
else
{
alert("Compte créé avec succès")
window.location.href = "login.html"
}

})