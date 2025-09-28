$(document).ready(function () {
    $("#registerForm").submit(function (e) {
        e.preventDefault();
        let user = { name: $("#name").val(), email: $("#email").val(), password: $("#password").val() };
        $.ajax({
            url: "php/register.php",
            type: "POST",
            data: JSON.stringify(user),
            contentType: "application/json",
            success: function (res) {
                let data = JSON.parse(res);
                if (data.status === "success") {
                    alert("Registration Successful!");
                    window.location.href = "login.html";
                } else { alert("Registration Failed!"); }
            }
        });
    });
});