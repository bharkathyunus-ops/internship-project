// js/login.js
$(function(){
  $('#loginBtn').click(function(){
    const data = { email: $('#email').val().trim(), password: $('#password').val() };
    $('#msg').html('');
    $.ajax({
      url: 'php/login.php',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(data),
      success: function(resp) {
        if (resp.success) {
          // Save token in localStorage (browser holds token only)
          localStorage.setItem('session_token', resp.token);
          localStorage.setItem('fullname', resp.fullname || '');
          $('#msg').html('<div class="alert alert-success">Logged in. Redirecting to profile...</div>');
          setTimeout(()=>{ window.location.href = 'profile.html'; }, 700);
        } else {
          $('#msg').html('<div class="alert alert-danger">'+resp.message+'</div>');
        }
      },
      error: function(){ $('#msg').html('<div class="alert alert-danger">Server error</div>'); }
    });
  });
});
