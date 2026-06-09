function giai_pt_bac_nhat() {
    var a = eval(f.so_a.value);
    var b = eval(f.so_b.value);
    var c;
    if (a == 0) {
        if (b == 0) {
            c = 'Phương trình vô số nghiệm';
        } else {
            c = 'Phương trình vô nghiệm';
        }
    } else {
        c = 'Phương trình co nghiệm x= ';
        c += -b / a;
    }
    f.kq.value = c;
}