$(function () {
  const form = $('#loginForm');
  const btn  = $('#loginBtn');

  // prevent multiple bindings
  form.off('submit.login').on('submit.login', function (e) {
    e.preventDefault();               // <-- stop normal form post
    btn.prop('disabled', true);

    const payload = {
      email: $('#login_email').val().trim(),
      password: $('#login_password').val()
    };

    $.ajax({
      url: 'php/login.php',
      method: 'POST',
      contentType: 'application/json', // SEND JSON
      dataType: 'json',                // EXPECT JSON
      data: JSON.stringify(payload)
    })
    .done(function (res) {
      if (res && res.token) {
        localStorage.setItem('auth_token', res.token);
        window.location.href = 'profile.html';
      } else {
        alert(res?.error || 'Unexpected response');
      }
    })
    .fail(function (xhr) {
      alert((xhr.responseJSON && xhr.responseJSON.error) || xhr.responseText || 'Login failed');
    })
    .always(function () { btn.prop('disabled', false); });
  });
});
