$(function () {
  const token = localStorage.getItem('auth_token');
  if (!token) { location.replace('login.html'); return; }

  // --- Load profile ---
  $.ajax({
    url: 'php/profile.php',
    method: 'GET',
    headers: { Authorization: 'Bearer ' + token },
    dataType: 'json'
  }).done(function (res) {
    if (res.user) {
      $('#name').val(res.user.name || '');
      $('#email').val(res.user.email || '');
      $('#age').val(res.user.age || '');
      $('#dob').val(res.user.dob || '');          // server returns YYYY-MM-DD
      $('#contact').val(res.user.contact || '');
    } else {
      alert(res.error || 'Failed to load profile');
    }
  }).fail(function (xhr) {
    alert(xhr.responseJSON?.error || 'Failed to load profile');
  });

  function toISO(d) {
    if (!d) return null;
    // if dd-mm-yyyy -> convert
    const m = d.match(/^(\d{2})-(\d{2})-(\d{4})$/);
    if (m) return `${m[3]}-${m[2]}-${m[1]}`;
    return d; // assume already yyyy-mm-dd
  }

  $('#profileForm').on('submit', function (e) {
    e.preventDefault();
    const payload = {
      age: parseInt($('#age').val(), 10) || null,
      dob: toISO(($('#dob').val() || '').trim()),
      contact: ($('#contact').val() || '').trim() || null
    };

    $.ajax({
      url: 'php/profile.php',
      method: 'POST',
      headers: { Authorization: 'Bearer ' + token },
      contentType: 'application/json',
      dataType: 'json',
      data: JSON.stringify(payload)
    }).done(function () {
      alert('Profile updated!');
    }).fail(function (xhr) {
      alert(xhr.responseJSON?.error || 'Update failed');
    });
  });

  $('#logoutBtn').on('click', function () {
    $.ajax({
      url: 'php/profile.php',
      method: 'DELETE',
      headers: { Authorization: 'Bearer ' + token }
    }).always(function () {
      localStorage.removeItem('auth_token');
      location.replace('login.html');
    });
  });
});
