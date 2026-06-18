<?php
$pictureup=$_FILES["book_img"];
if (empty($pictureup["size"])) {
 $des = "" ;}else{ $imglocate="tmp/";
	$fileupload1=$pictureup["tmp_name"];
if($fileupload1){
	$g_img=explode(".",$pictureup["name"]);
	$lastname=$g_img[1];
	$file_up=time().".".$lastname;
if($lastname=="gif" or $lastname=="jpg" or $lastname=="jpeg" or $lastname=="swf" or $lastname=="png"){ 
$des=$imglocate.$file_up;
copy($fileupload1,$des);
}}}
$strobj.="<img name='img1' id='img1' src='".$des."' style='height:300px;overflow:auto;' alt='Thumbnail'/>";
$str.= "<script language=\"javascript\">";
$str.="var pl=parent.document.getElementById('mypic1');";
$str.="pl.innerHTML=\"$strobj\";";
$str.="</script>";
echo $str; ?>
