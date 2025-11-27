// js/register.js
$(function(){
  $('#submitBtn').click(function(){
    const data = {
      fullname: $('#fullname').val().trim(),
      email: $('#email').val().trim(),
      password: $('#password').val(),
      age: $('#age').val(),
      dob: $('#dob').val(),
      contact: $('#contact').val().trim()
    };
    $('#submitBtn').prop('disabled', true);
    $('#msg').html('');
    $.ajax({
      url: 'php/register.php',
      method: 'POST',
      data: JSON.stringify(data),
      contentType: 'application/json',
      success: function(resp) {
        if (resp.success) {
          $('#msg').html('<div class="alert alert-success">' + resp.message + '. <a href="login.html">Login now</a></div>');
          $('#registerForm')[0].reset();
        } else {
          $('#msg').html('<div class="alert alert-danger">' + resp.message + '</div>');
        }
      },
      error: function(xhr){
        $('#msg').html('<div class="alert alert-danger">Server error</div>');
      },
      complete: function(){ $('#submitBtn').prop('disabled', false); }
    });
  });
});
