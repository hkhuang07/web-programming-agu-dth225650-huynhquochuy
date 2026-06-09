			<?php
			function KiemTraNgay(&$GiaTriNgay)
			{
				$arr = explode("/", $GiaTriNgay);
				
				$ngay = (int)$arr[0];
				$thang = (int)$arr[1];
				$nam = (int)$arr[2];				
				if(checkdate($thang, $ngay, $nam))
				{
					$GiaTriNgay = $nam . "-" . $thang . "-" . $ngay;
					
					return true;
				}
				else
					return false;
			}			
			function DinhDangNgay($GiaTriNgay)
			{
				$arr = explode("-", $GiaTriNgay);				
				$ngay = $arr[2];
				$thang = $arr[1];
				$nam = $arr[0];				
				return $ngay . "/" . $thang . "/" . $nam;
			}
			?>		
