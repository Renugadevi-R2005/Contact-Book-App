function validateForm() {
    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;

    if (name === "" || phone === "") {
        alert("Name and Phone cannot be empty");
        return false;
    }

    if (isNaN(phone)) {
        alert("Phone number must contain digits only");
        return false;
    }

    return true;
}