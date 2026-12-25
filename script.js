
function registerStudent(event) {

    event.preventDefault();

    let name = document.getElementById("name").value;
    let usn = document.getElementById("usn").value;
    let email = document.getElementById("email").value;
    let branch = document.getElementById("branch").value;
    let semester = document.getElementById("semester").value;

    if (name.trim() === "" || usn.trim() === "" || email.trim() === "") {
        alert("Please fill all the required fields");
        return;
    }

    document.getElementById("result").innerHTML =
        "<h3>Student Registered Successfully!</h3>" +
        "Name: " + name + "<br>" +
        "USN: " + usn + "<br>" +
        "Email: " + email + "<br>" +
        "Branch: " + branch + "<br>" +
        "Semester: " + semester;
}

 
