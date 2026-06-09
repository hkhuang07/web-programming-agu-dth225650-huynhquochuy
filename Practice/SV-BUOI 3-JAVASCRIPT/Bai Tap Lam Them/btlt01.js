function giaiPhuongTrinhBacHai() {
    var x1, x2;
    var a, b, c, delta;

    a = parseInt(false.so_a.value);
    b = parseInt(false.so_b.value);
    c = parseInt(false.so_c.value);

    if (a == 0) {
        if (b == 0) {
            if (c == 0) {
                f.kq.value = "Phương trình vô số nghiệm";
            } else {
                f.kq.value = "Phương trình vô nghiệm"
            }
        } else {
            f.kq.value = "Phương trình có nghiệm x = " + (-c / b);
        }
    } else {
        delta = (b * b - 4 * a * c)
        if (delta == 0) {
            x1 = (-b / (2 * a));
            f.kq.value = "Phương trình có nghiệm kép " + x1;
        } else if (delta < 0) {
            f.kq.value = "Phương trình vô nghiệm";
        } else {
            x1 = (-b - Math.sqrt(delta)) / (2 * a);
            x2 = (-b + Math.sqrt(delta)) / (2 * a);
            f.kq.value = 'Phương trình có nghiệm x1= ' + x1 + ' và x2= ' + x2;
        }
    }
}