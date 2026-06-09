function tinh() {
    var tiengiat = 0;
    var tienhap = 0;
    var tienui = 0;
    if (f1.giat.checked == true)
        tiengiat = f1.giat.value;
    if (f1.hap.checked == true)
        tienhap = f1.hap.value;
    if (f1.ui.checked == true)
        tienui = f1.ui.value;
    if (f1.sokg.value != '')
        f1.sotien.value = (eval(tiengiat) + eval(tienhap) + eval(tienui)) * f1.sokg.value;
    else
        alert("Vui lòng nhập số kg!");
}