// Remove the Username and Remember Me fields
['user_login', 'rememberme','wp-submit'].forEach(function(id) {
    var element = document.getElementById(id);
    if (element) {
        element.closest('p').remove();
    }
});

// Remove the Password field
var nav = document.getElementById('nav');
if (nav) {
    nav.remove();
}

var userPass = document.getElementById('user_pass');
if (userPass) {
    var userPassWrap = userPass.closest('.user-pass-wrap');
    if (userPassWrap) {
        userPassWrap.remove();
    }
}