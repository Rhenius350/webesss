function validateAndSend() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm").value;
    let phone = document.getElementById("phone").value.trim();
    let genderObj = document.querySelector('input[name="gender"]:checked');
    let gender = genderObj ? genderObj.value : "";

    let msg = document.getElementById("message");

    // Client-side validation
    if (name === "" || email === "" || password === "" || confirm === "" || phone === "" || gender === "") {
        msg.innerHTML = "❌ All fields are required!";
        return;
    }

    if (!email.includes("@") || !email.includes(".")) {
        msg.innerHTML = "❌ Invalid email format!";
        return;
    }

    if (password.length < 6) {
        msg.innerHTML = "❌ Password must be at least 6 characters!";
        return;
    }

    if (password !== confirm) {
        msg.innerHTML = "❌ Passwords do not match!";
        return;
    }

    if (!/^[0-9]{10}$/.test(phone)) {
        msg.innerHTML = "❌ Invalid phone number!";
        return;
    }

    sendData();
}

function sendData() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let phone = document.getElementById("phone").value;

    let genderObj = document.querySelector('input[name="gender"]:checked');
    let gender = genderObj ? genderObj.value : "";

    let msg = document.getElementById("message");

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "server.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            msg.innerHTML = xhr.responseText;
        }
    };

    xhr.send(
        "name=" + encodeURIComponent(name) +
        "&email=" + encodeURIComponent(email) +
        "&password=" + encodeURIComponent(password) +
        "&phone=" + encodeURIComponent(phone) +
        "&gender=" + encodeURIComponent(gender)
    );
}