<?php
function filestamp($f) {
	echo "www.gbs-landesverband-bw.de".($f)." | Stand ";
	echo strftime("%d.%m.%Y");
	echo strftime(" %H:%M");
}
function datestamp() {
	echo strftime("%d.%m.%Y");
}
?>