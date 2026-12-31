<?php
$ruta = htmlspecialchars($_GET['ruta'] ?? '', ENT_QUOTES, 'UTF-8');
$conductor = htmlspecialchars($_GET['conductor'] ?? '', ENT_QUOTES, 'UTF-8');
$hora = htmlspecialchars($_GET['hora'] ?? '', ENT_QUOTES, 'UTF-8');
$transporte = htmlspecialchars($_GET['transporte'] ?? '', ENT_QUOTES, 'UTF-8');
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
<div id="roundrect1" style="position:absolute; overflow:hidden; left:132px; top:85px; width:789px; height:546px; z-index:0"><img border=0 width="100%" height="100%" alt="" src="images/roundrect12906750.gif"></div>

<div id="roundrect2" style="position:absolute; overflow:hidden; left:154px; top:124px; width:294px; height:417px; z-index:1"><img border=0 width="100%" height="100%" alt="" src="images/roundrect12940625.gif"></div>

<div id="roundrect3" style="position:absolute; overflow:hidden; left:450px; top:124px; width:444px; height:416px; z-index:2"><img border=0 width="100%" height="100%" alt="" src="images/roundrect12955968.gif"></div>

<div id="roundrect4" style="position:absolute; overflow:hidden; left:189px; top:179px; width:182px; height:39px; z-index:3"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13171328.gif"></div>

<div id="roundrect6" style="position:absolute; overflow:hidden; left:190px; top:444px; width:182px; height:39px; z-index:4"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13179312.gif"></div>

<div id="roundrect7" style="position:absolute; overflow:hidden; left:190px; top:344px; width:182px; height:39px; z-index:5"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13179781.gif"></div>

<div id="roundrect8" style="position:absolute; overflow:hidden; left:188px; top:262px; width:182px; height:39px; z-index:6"><img border=0 width="100%" height="100%" alt="" src="images/roundrect13180218.gif"></div>

<div id="text1" style="position:absolute; overflow:hidden; left:208px; top:187px; width:150px; height:28px; z-index:7">
<div class="wpmd">
<div><font face="Candara" class="ws12">AGREGAR RUTA</font></div>
</div></div>

<div id="text2" style="position:absolute; overflow:hidden; left:192px; top:269px; width:212px; height:28px; z-index:8">
<div class="wpmd">
<div><font face="Candara" class="ws12">TRANSPORTE ASIGNADO</font></div>
</div></div>

<div id="text3" style="position:absolute; overflow:hidden; left:198px; top:352px; width:170px; height:28px; z-index:9">
<div class="wpmd">
<div><font face="Candara" class="ws12">ASIGNAR CONDUCTOR</font></div>
</div></div>

<div id="text4" style="position:absolute; overflow:hidden; left:206px; top:452px; width:150px; height:28px; z-index:10">
<div class="wpmd">
<div><font face="Candara" class="ws12">AGREGAR HORA</font></div>
</div></div>

<input name="eliminar" type="submit" value="SALIR" style="position:absolute;left:215px;top:554px;z-index:11">
<input form="form1" name="crear" type="submit" value="CREAR PLANILLA" style="position:absolute;left:464px;top:554px;z-index:15">
<input form="form1" name="formbutton3" type="submit" value="LLENAR PLANILLA" style="position:absolute;left:462px;top:587px;z-index:16">
<div id="text5" style="position:absolute; overflow:hidden; left:466px; top:131px; width:376px; height:90px; z-index:17">
<div class="wpmd">
<div align=center><font color="#09D3FF" face="Chaparral Pro" class="ws20"><B>DISEÑO DE ENTRADA DE TRANSPORTE</B></font></div>
</div></div>

<form id="form1" name="form1" target="_top" action="entrada.php" style="margin:0px">
<input name="ruta" value="<?php echo $ruta?>" type="text" style="position:absolute;width:394px;left:465px;top:191px;z-index:12">
<input name="conductor" value="<?php echo $conductor?>" type="text" style="position:absolute;width:394px;left:458px;top:348px;z-index:13">
<input name="hora" value="<?php echo $hora?>" type="text" style="position:absolute;width:394px;left:463px;top:447px;z-index:14">
<select name="transporte" style="position:absolute;left:462px;top:272px;width:398px;z-index:20">
<option value="BUS"<?php if ($transporte === 'BUS') echo ' selected'?>>BUS</option>
<option value="TREN"<?php if ($transporte === 'TREN') echo ' selected'?>>TREN</option>
<option value="AVION"<?php if ($transporte === 'AVION') echo ' selected'?>>AVION</option>
<option value="BARCO"<?php if ($transporte === 'BARCO') echo ' selected'?>>BARCO</option>
</select>
</form>

<div id="image1" style="position:absolute; overflow:hidden; left:689px; top:551px; width:222px; height:76px; z-index:19"><img src="images/paste20.jpg" alt="" title="" border=0 width=222 height=76></div>


</body>
</html>
