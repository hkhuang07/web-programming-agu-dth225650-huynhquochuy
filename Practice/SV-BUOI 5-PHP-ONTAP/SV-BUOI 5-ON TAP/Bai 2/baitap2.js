// Hiển thị ngày hiện tại vào ô "Ngày"
function HienThiNgay() {
  const dateInput = document.getElementsByName("txtNgay")[0];
  const today = new Date();
  const day = today.getDate().toString().padStart(2, "0");
  const month = (today.getMonth() + 1).toString().padStart(2, "0");
  const year = today.getFullYear();
  dateInput.value = `${day}/${month}/${year}`;
}

// Fill năm sinh (nếu cần)
function FillNamSinh() {
  var today = new Date();
  var year = today.getFullYear();
  for (var i = 1970; i <= year; i++) {
    document.writeln("<option value='" + i + "'>" + i + "</option>");
  }
}

// Hàm kiểm tra dữ liệu nhập vào
function kiemTra() {
  let hoTen = document.getElementsByName("txtHoTen")[0].value.trim();
  let ngaySinh = document.getElementsByName("sltNgaySinh")[0]?.value.trim();
  let dienThoai = document.getElementsByName("txtDienThoai")[0].value.trim();
  let diaChi = document.getElementsByName("txtDiaChi")[0]?.value.trim();
  let email = document.getElementsByName("txtEmail")[0]?.value.trim();
  let thoiHanElements = document.getElementsByName("radThoiHan");

  // Kiểm tra các trường bắt buộc
  if (
    hoTen === "" ||
    ngaySinh === "" ||
    dienThoai === "" ||
    diaChi === "" ||
    email === ""
  ) {
    alert("Vui lòng điền đầy đủ các trường có dấu *.");
    return false;
  }

  // Họ tên ít nhất 4 ký tự
  if (hoTen.length < 4) {
    alert("Họ tên phải có ít nhất 4 ký tự.");
    return false;
  }

  // Khách hàng phải lớn hơn 15 tuổi
  let ngaySinhDate = new Date(ngaySinh);
  let ngayHienTai = new Date();
  let tuoi = ngayHienTai.getFullYear() - ngaySinhDate.getFullYear();
  const thangHienTai = ngayHienTai.getMonth();
  const thangSinh = ngaySinhDate.getMonth();
  if (
    thangHienTai < thangSinh ||
    (thangHienTai === thangSinh &&
      ngayHienTai.getDate() < ngaySinhDate.getDate())
  ) {
    tuoi--;
  }
  if (tuoi <= 15) {
    alert("Khách hàng phải lớn hơn 15 tuổi.");
    return false;
  }

  // Phải chọn 1 thời hạn trả
  let thoiHanChon = false;
  for (let i = 0; i < thoiHanElements.length; i++) {
    if (thoiHanElements[i].checked) {
      thoiHanChon = true;
      break;
    }
  }
  if (!thoiHanChon) {
    alert("Vui lòng chọn thời hạn trả.");
    return false;
  }

  // Điện thoại phải là số
  var regPhone = /^(0|\+84)(3|5|7|8|9)\d{8}$/;

  if (dienThoai == "") {
    alert("Bạn chưa nhập số điện thoại");
    f.txtDienThoai.focus();
    return false;
  } else if (!regPhone.test(dienThoai)) {
    alert("Số điện thoại không hợp lệ. Vui lòng nhập đúng định dạng!");
    f.txtDienThoai.focus();
    return false;
  }

  // Kiểm tra email hợp lệ
  var acon = email.indexOf("@");
  var dot = email.lastIndexOf(".");
  var space = email.indexOf(" ");
  if (acon < 1 || dot < acon + 2 || dot == email.length - 1 || space != -1) {
    alert("Email không hợp lệ!");
    return false;
  }

  alert("Dữ liệu hợp lệ!");
  return true;
}

// Gọi hàm hiển thị ngày ngay khi tải trang
window.onload = HienThiNgay;
