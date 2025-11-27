// js/profile.js
$(function(){
  function showMessage(html){ $('#msg').html(html); }

  const token = localStorage.getItem('session_token');
  if (!token) {
    showMessage('<div class="alert alert-warning">Not logged in. <a href="login.html">Login</a></div>');
    $('#profileBox').hide();
    $('#logoutBtn').hide();
    return;
  }

  $.ajax({
    url: 'php/profile.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ token: token }),
    success: function(resp) {
      if (!resp.success) {
        showMessage('<div class="alert alert-danger">'+resp.message+'</div>');
        $('#profileBox').hide();
        return;
      }
      const u = resp.user;
      $('#profileBox').html(`
        <table class="table">
          <tr><th>Name</th><td>${u.fullname}</td></tr>
          <tr><th>Email</th><td>${u.email}</td></tr>
          <tr><th>Age</th><td>${u.age || ''}</td></tr>
          <tr><th>DOB</th><td>${u.dob || ''}</td></tr>
          <tr><th>Contact</th><td>${u.contact || ''}</td></tr>
          <tr><th>Joined</th><td>${u.created_at}</td></tr>
        </table>
      `);
      showMessage('<div class="alert alert-success">Profile loaded</div>');
    },
    error: function(){ showMessage('<div class="alert alert-danger">Server error</div>'); }
  });

  $('#logoutBtn').click(function(){
    const token = localStorage.getItem('session_token');
    $.ajax({
      url: 'php/logout.php',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({ token: token }),
      success: function(){ localStorage.removeItem('session_token'); localStorage.removeItem('fullname'); window.location.href='login.html'; },
      error: function(){ localStorage.removeItem('session_token'); window.location.href='login.html'; }
    });
  });
});
