document.getElementById("applicationForm").addEventListener("submit", function(event) {

    event.preventDefault();

    let nic = document.getElementById("nic").value.trim();
    let name = document.getElementById("name").value.trim();
    let address = document.getElementById("address").value.trim();
    let contact = document.getElementById("contact").value.trim();
    let age = document.getElementById("age").value.trim();

    let olresult = document.querySelector(
        'input[name="olresult"]:checked'
    );


    if (nic === "") {
        alert("Please enter NIC No.");
        return;
    }


    if (name === "") {
        alert("Please enter Name.");
        return;
    }


    if (address === "") {
        alert("Please enter Address.");
        return;
    }


    if (contact === "") {
        alert("Please enter Contact No.");
        return;
    }


    if (!/^[0-9]{10}$/.test(contact)) {
        alert("Contact No must contain 10 digits.");
        return;
    }


    if (age === "") {
        alert("Please enter Age.");
        return;
    }


    if (age < 1) {
        alert("Please enter a valid Age.");
        return;
    }


    if (!olresult) {
        alert("Please select O/L Result.");
        return;
    }


    alert("Application details are valid.");

    this.submit();
});
