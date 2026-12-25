JavaScript (script.js)
function registerStudent() {

    let name = document.getElementById("name").value;
    let usn = document.getElementById("usn").value;
    let email = document.getElementById("email").value;
    let branch = document.getElementById("branch").value;

    if (name == "" || usn == "" || email == "") {
        alert("Please fill all the required fields");
        return;
    }

    document.getElementById("result").innerHTML =
        "Registration Successful!<br>" +
        "Name: " + name + "<br>" +
        "USN: " + usn + "<br>" +
        "Email: " + email + "<br>" +
        "Branch: " + branch;

}
