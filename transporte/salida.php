<?php
$ra = htmlspecialchars($_POST['ra'] ?? '', ENT_QUOTES, 'UTF-8');
$tt = htmlspecialchars($_POST['tt'] ?? '', ENT_QUOTES, 'UTF-8');
$ca = htmlspecialchars($_POST['ca'] ?? '', ENT_QUOTES, 'UTF-8');
$hora = htmlspecialchars($_POST['hora'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Untitled</title>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
<meta name="generator" content="Web Page Maker">
<style type="text/css">
/*----------Text Styles----------*/
.ws6 {font-size: 8px;}
.ws7 {font-size: 9.3px;}
.ws8 {font-size: 11px;}
.ws9 {font-size: 12px;}
.ws10 {font-size: 13px;}
.ws11 {font-size: 15px;}
.ws12 {font-size: 16px;}
.ws14 {font-size: 19px;}
.ws16 {font-size: 21px;}
.ws18 {font-size: 24px;}
.ws20 {font-size: 27px;}
.ws22 {font-size: 29px;}
.ws24 {font-size: 32px;}
.ws26 {font-size: 35px;}
.ws28 {font-size: 37px;}
.ws36 {font-size: 48px;}
.ws48 {font-size: 64px;}
.ws72 {font-size: 96px;}
.wpmd {font-size: 13px;font-family: Arial,Helvetica,Sans-Serif;font-style: normal;font-weight: normal;}
/*----------Para Styles----------*/
DIV,UL,OL /* Left */
{
 margin-top: 0px;
 margin-bottom: 0px;
}
</style>

</head>
<body bgColor="#C0C0C0">
<div id="roundrect1" style="position:absolute; overflow:hidden; left:133px; top:87px; width:789px; height:546px; z-index:0"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728625.gif"></div>

<div id="roundrect2" style="position:absolute; overflow:hidden; left:154px; top:124px; width:294px; height:417px; z-index:1"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728625.gif"></div>

<div id="roundrect3" style="position:absolute; overflow:hidden; left:450px; top:124px; width:444px; height:416px; z-index:2"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728625.gif"></div>

<div id="roundrect4" style="position:absolute; overflow:hidden; left:189px; top:179px; width:182px; height:39px; z-index:3"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728625.gif"></div>

<div id="roundrect6" style="position:absolute; overflow:hidden; left:190px; top:444px; width:182px; height:39px; z-index:4"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728609.gif"></div>

<div id="roundrect7" style="position:absolute; overflow:hidden; left:190px; top:344px; width:182px; height:39px; z-index:5"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728609.gif"></div>

<div id="roundrect8" style="position:absolute; overflow:hidden; left:188px; top:262px; width:182px; height:39px; z-index:6"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13728609.gif"></div>

<div id="text1" style="position:absolute; overflow:hidden; left:208px; top:187px; width:150px; height:28px; z-index:7">
<div class="wpmd">
<div><font face="Candara" class="ws14">RUTA ASIGNADA</font></div>
</div></div>

<div id="text2" style="position:absolute; overflow:hidden; left:186px; top:270px; width:186px; height:28px; z-index:8">
<div class="wpmd">
<div><font face="Candara" class="ws14">TIPO DE TRANSPORTE</font></div>
</div></div>

<div id="text3" style="position:absolute; overflow:hidden; left:197px; top:352px; width:170px; height:28px; z-index:9">
<div class="wpmd">
<div><font face="Candara" class="ws12">CONDUCTOR ASIGNADO</font></div>
</div></div>

<div id="text4" style="position:absolute; overflow:hidden; left:206px; top:452px; width:150px; height:28px; z-index:10">
<div class="wpmd">
<div><font face="Candara" class="ws14">HORA QUE SALIO</font></div>
</div></div>

<input name="salir" type="submit" value="SALIR" style="position:absolute;left:252px;top:552px;z-index:11">
<div id="text5" style="position:absolute; overflow:hidden; left:466px; top:131px; width:376px; height:90px; z-index:17">
<div class="wpmd">
<div align=center><font color="#09D3FF" face="Chaparral Pro" class="ws20"><B>DISEÑO DE SALIDA DE TRANSPORTE</B></font></div>
</div></div>

<form name="form1" target="_top" method="POST" action="salida.php" style="margin:0px">
<input name="ra" value="<?php echo $ra?>" type="text" style="position:absolute;width:394px;left:466px;top:189px;z-index:12">
<input name="tt" value="<?php echo $tt?>" type="text" style="position:absolute;width:394px;left:466px;top:265px;z-index:13">
<input name="ca" value="<?php echo $ca?>" type="text" style="position:absolute;width:394px;left:458px;top:348px;z-index:14">
<input name="hora" value="<?php echo $hora?>" type="text" style="position:absolute;width:394px;left:463px;top:447px;z-index:15">
<input name="modificar" type="submit" value="MODIFICAR DATOS" style="position:absolute;left:459px;top:552px;z-index:16">
</form>

<div id="image1" style="position:absolute; overflow:hidden; left:724px; top:556px; width:188px; height:71px; z-index:19"><img src="images/paste19.jpg" alt="" title="" border=0 width=188 height=71></div>


</body>
</html>
