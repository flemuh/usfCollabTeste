window.onload = function() {
	setTimeout("spinCheck()", 3000);
};


function spinCheck() {
	setTimeout("funcao()", 3000);
	 var els = document.getElementsByClassName('spin');
		for(var i = 0; i < els.length; i++) {
		    els[i].style.display='none';
	}
	var els = document.getElementsByClassName('check');
		for(var i = 0; i < els.length; i++) {
		    els[i].style.display='inline-block';
	}

	
};