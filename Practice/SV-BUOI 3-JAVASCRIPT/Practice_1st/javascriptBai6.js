function Check() {
    /*/solution 1
    //get information from form
    var username1 = f.txtTDN.value;
    var password1 = f.txtMK.value;
    var confirmpass1 = f.txtXNMK.value;*/
    //solution 2
    var username = document.getElementsByName("txtTDN")[0].value;
    var password = document.getElementsByName("txtMK")[0].value;
    var confirmpass = document.getElementsByName("txtXNMK")[0].value;
    //Check
    if (username == "" || password == "" || confirmpass == "") {
        alert("Fields cannot empty!");
        return false;
    }
    if (username.length < 6) {
        alert("Username must be more than 6 characters")
        return false;
    }
    if (password != confirmpass) {
        alert("Confirm password is incorrect!")
        return false;
    }
    alert('Login successfully!')
    return true;
}