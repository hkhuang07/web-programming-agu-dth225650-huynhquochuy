<head>
	<style>
		#bigPic img{
			height: 225px;
			width: 750px;
		}
	</style>
</head>

<body>
	<div id='wrapper'>
		
		<div >
			<div id="bigPic">
				<img  src="images/h1.jpg" alt="" />
				<img  src="images/h2.jpg" alt="" />
				<img  src="images/h3.png" alt="" />
				<img  src="images/h4.png" alt="" />
				<img  src="images/h5.png" alt="" />
				<img  src="images/h6.png" alt="" />
				<img  src="images/h7.png" alt="" />
				<img  src="images/h8.png" alt="" />
			</div>
			
			
			<ul id="thumbs">
				<li class='active' rel='1'><img src="images/h1_thumb.jpg" alt="" /></li>
				<li rel='2'><img src="images/h2_thumb.jpg" alt="" /></li>
				<li rel='3'><img src="images/h3_thumb.png" alt="" /></li>
				<li rel='4'><img src="images/h4_thumb.png" alt="" /></li>
				<li rel='5'><img src="images/h5_thumb.png" alt="" /></li>
				<li rel='6'><img src="images/h6_thumb.png" alt="" /></li>
				<li rel='7'><img src="images/h7_thumb.png" alt="" /></li>
				<li rel='8'><img src="images/h8_thumb.png" alt="" /></li>
			</ul>
		
		</div>
		
	</div>
	
	</div>

	<script type="text/javascript">
	var currentImage;
    var currentIndex = -1;
    var interval;
    function showImage(index){
        if(index < $('#bigPic img').length){
        	var indexImage = $('#bigPic img')[index]
            if(currentImage){   
            	if(currentImage != indexImage ){
                    $(currentImage).css('z-index',2);
                    clearTimeout(myTimer);
                    $(currentImage).fadeOut(250, function() {
					    myTimer = setTimeout("showNext()", 3000);
					    $(this).css({'display':'none','z-index':1})
					});
                }
            }
            $(indexImage).css({'display':'block', 'opacity':1});
            currentImage = indexImage;
            currentIndex = index;
            $('#thumbs li').removeClass('active');
            $($('#thumbs li')[index]).addClass('active');
        }
    }
    
    function showNext(){
        var len = $('#bigPic img').length;
        var next = currentIndex < (len-1) ? currentIndex + 1 : 0;
        showImage(next);
    }
    
    var myTimer;
    
    $(document).ready(function() {
	    myTimer = setTimeout("showNext()", 3000);
		showNext(); //loads first image
        $('#thumbs li').bind('click',function(e){
        	var count = $(this).attr('rel');
        	showImage(parseInt(count)-1);
        });
	});
    
	
	</script>	
</body>	
