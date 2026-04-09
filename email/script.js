document.getElementById("myForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("validate.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        // Clear old errors
        document.getElementById("nameError").innerText = "";
        document.getElementById("emailError").innerText = "";

        if (data.status === "error") {
            if (data.errors.name) {
                document.getElementById("nameError").innerText = data.errors.name;
            }
            if (data.errors.email) {
                document.getElementById("emailError").innerText = data.errors.email;
            }
        } else {
            document.getElementById("result").innerText = "Form submitted successfully!";
        }
    });
});