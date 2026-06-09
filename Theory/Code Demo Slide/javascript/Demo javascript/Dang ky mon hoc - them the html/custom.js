function taoLop()
{
 var lop =[
	  "DH13TH",
	  "DH14TH",
	  "DH14PM",
	  "DH15TH",
	  "DH15PM",
	  "DH16TH",
	  "DH16PM"
  ];
  for (var i=0; i<lop.length;i++)
  {
	  document.write("<option value=' "+ lop[i]+ "' >" + lop[i] +"</option>");
  }
}
function taoMon()
{
  var mon =[
	  "Tin Học Đại Cương 2",
	  "Lập Trình Web",
	  "Lập Trình Quản Lý",
	  "Cơ Sở Dữ Liệu",
	  "Chuyên Đề Ngôn Ngữ Lập Trình 3",
	  "Toán Rời Rạc"
  ];
  for (var i=0; i<mon.length;i++)
  {
	  document.write("<option value=' "+ mon[i]+ "' >" + mon[i] +"</option>");
  }
}

// tạo các mảng
var aMSSV =[];
var aHoTen=[];
var aLop=[];
var aMon=[];


function dangKy()
{
	var mssv =frmDK.txtMSSV.value;
	var hoTen=frmDK.txtHoTen.value;
	//kiem tra viec nhap du lieu
	if (mssv.trim()==""|| hoTen.trim()=="")
	{
		alert("MSSV hoặc Họ tên không được bỏ trống");
		return;
	}
	
	var lop=frmDK.cboLop.value;
	var mon=frmDK.cboMon.value;

	
	// thêm thông tin vào mảng
	aMSSV.push(mssv);
	aHoTen.push(hoTen);
	aLop.push(lop);
	aMon.push(mon);
	
	document.getElementById("frmDK").reset();
	hienDanhSach();
}
function hienDanhSach()
{
	var divDS = document.getElementById("danhSach");
	var html = "<table>";
	html += "<tr>";
	html += "<th>MSSV</th>";
	html += "<th>Họ Tên</th>";
	html += "<th>Lớp</th>";
	html += "<th>Môn</th>";
	html += "</tr>";


	for(var i=0; i < aMSSV.length; i++)
	{
		html += "<tr>";
		html += "<td>" + aMSSV[i] + "</td>";
		html += "<td>" + aHoTen[i] + "</td>";
		html += "<td>" + aLop[i] + "</td>";
		html += "<td>" + aMon[i] + "</td>";
		html += "</tr>";
	}

	html += "</table>";
	divDS.innerHTML = html;
}