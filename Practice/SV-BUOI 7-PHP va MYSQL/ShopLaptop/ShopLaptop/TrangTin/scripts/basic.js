function ShowTime(){
	var d = new Date();
	var hour = d.getHours();
	var minute = d.getMinutes();
	var second = d.getSeconds();
	
	
	
	var date = d.getDate();
	var month = d.getMonth() + 1;
	var year = d.getFullYear();

	var day = d.getDay();

	switch(day)
	{
		case 0: day = "Sunday"; break;
		case 1: day = "Monday"; break;
		case 2: day = "Tuesday"; break;
		case 3: day = "Wednesday"; break;
		case 4: day = "dayrsday"; break;
		case 5: day = "Friday"; break;
		case 6: day = "Saturday"; break;
	}
	var s = "Today: ";
	s += ((date<10) ? '0' : '') + date+ '/';
	s += ((month<10) ? '0' : '') + month+'/';
	s += year + ' - ';
	s += (hour>12) ? (hour-12) : hour;
	s += ((minute<10) ? ':0' : ':') + minute;
	s += ((second<10) ? ':0' : ':') + second;
	s += (hour>12) ? ' P.M' : ' A.M';
	
	document.getElementById('menu2').innerHTML= s;
	
	var t = setTimeout('ShowTime()',1000);
}