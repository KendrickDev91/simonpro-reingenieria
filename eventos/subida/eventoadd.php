<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "eventoinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$evento_add = new cevento_add();
$Page =& $evento_add;

// Page init
$evento_add->Page_Init();

// Page main
$evento_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var evento_add = new ew_Page("evento_add");

// page properties
evento_add.PageID = "add"; // page ID
evento_add.FormID = "feventoadd"; // form ID
var EW_PAGE_ID = evento_add.PageID; // for backward compatibility

// extend page with ValidateForm function
evento_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_eve_dep_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_dep_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_prv_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_prv_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_mun_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_mun_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_lug"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_lug->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_nom->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_des"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_des->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_obj"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_obj->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_dur"];
		if (elm && !ew_CheckNumber(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_dur->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_fei"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_fei->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_fei"];
		if (elm && !ew_CheckEuroDate(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_fei->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_fef"];
		if (elm && !ew_CheckEuroDate(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_fef->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_dis"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento->eve_dis->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_eve_hom"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_hom->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_muj"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_muj->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_dem"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_dem->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_lo1"];
		if (elm && !ew_CheckFileType(elm.value))
			return ew_OnError(this, elm, ewLanguage.Phrase("WrongFileType"));
		elm = fobj.elements["x" + infix + "_eve_fi1"];
		if (elm && !ew_CheckFileType(elm.value))
			return ew_OnError(this, elm, ewLanguage.Phrase("WrongFileType"));
		elm = fobj.elements["x" + infix + "_eve_fi2"];
		if (elm && !ew_CheckFileType(elm.value))
			return ew_OnError(this, elm, ewLanguage.Phrase("WrongFileType"));
		elm = fobj.elements["x" + infix + "_eve_fi3"];
		if (elm && !ew_CheckFileType(elm.value))
			return ew_OnError(this, elm, ewLanguage.Phrase("WrongFileType"));

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
evento_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_add.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script type="text/javascript">
<!--
var ew_DHTMLEditors = [];

//-->
</script>
<link rel="stylesheet" type="text/css" media="all" href="calendar/calendar-win2k-cold-1.css" title="win2k-1">
<script type="text/javascript" src="calendar/calendar.js"></script>
<script type="text/javascript" src="calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="calendar/calendar-setup.js"></script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento->TableCaption() ?><br><br>
<a href="<?php echo $evento->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_add->ShowMessage();
?>
<form name="feventoadd" id="feventoadd" action="<?php echo ew_CurrentPage() ?>" method="post" enctype="multipart/form-data" onsubmit="return evento_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="evento">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($evento->eve_dep_cod->Visible) { // eve_dep_cod ?>
	<tr<?php echo $evento->eve_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dep_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_dep_cod->CellAttributes() ?>><span id="el_eve_dep_cod">
<?php $evento->eve_dep_cod->EditAttrs["onchange"] = "ew_UpdateOpt('x_eve_prv_cod','x_eve_dep_cod',true); " . @$evento->eve_dep_cod->EditAttrs["onchange"]; ?>
<select id="x_eve_dep_cod" name="x_eve_dep_cod" title="<?php echo $evento->eve_dep_cod->FldTitle() ?>"<?php echo $evento->eve_dep_cod->EditAttributes() ?>>
<?php
if (is_array($evento->eve_dep_cod->EditValue)) {
	$arwrk = $evento->eve_dep_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($evento->eve_dep_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
</span><?php echo $evento->eve_dep_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_prv_cod->Visible) { // eve_prv_cod ?>
	<tr<?php echo $evento->eve_prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_prv_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_prv_cod->CellAttributes() ?>><span id="el_eve_prv_cod">
<?php $evento->eve_prv_cod->EditAttrs["onchange"] = "ew_UpdateOpt('x_eve_mun_cod','x_eve_prv_cod',true); " . @$evento->eve_prv_cod->EditAttrs["onchange"]; ?>
<select id="x_eve_prv_cod" name="x_eve_prv_cod" title="<?php echo $evento->eve_prv_cod->FldTitle() ?>"<?php echo $evento->eve_prv_cod->EditAttributes() ?>>
<?php
if (is_array($evento->eve_prv_cod->EditValue)) {
	$arwrk = $evento->eve_prv_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($evento->eve_prv_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `prv_cod`, `prv_nom`, '' AS Disp2Fld FROM `provincia`";
$sWhereWrk = "`prv_dep_cod` IN ({filter_value})";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_eve_prv_cod" id="s_x_eve_prv_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_eve_prv_cod" id="lft_x_eve_prv_cod" value="1">
</span><?php echo $evento->eve_prv_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_mun_cod->Visible) { // eve_mun_cod ?>
	<tr<?php echo $evento->eve_mun_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_mun_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_mun_cod->CellAttributes() ?>><span id="el_eve_mun_cod">
<?php $evento->eve_mun_cod->EditAttrs["onchange"] = "ew_UpdateOpt('x_eve_com_cod','x_eve_mun_cod',true); " . @$evento->eve_mun_cod->EditAttrs["onchange"]; ?>
<select id="x_eve_mun_cod" name="x_eve_mun_cod" title="<?php echo $evento->eve_mun_cod->FldTitle() ?>"<?php echo $evento->eve_mun_cod->EditAttributes() ?>>
<?php
if (is_array($evento->eve_mun_cod->EditValue)) {
	$arwrk = $evento->eve_mun_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($evento->eve_mun_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `mun_cod`, `mun_nom`, '' AS Disp2Fld FROM `municipio`";
$sWhereWrk = "`mun_prv_cod` IN ({filter_value})";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_eve_mun_cod" id="s_x_eve_mun_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_eve_mun_cod" id="lft_x_eve_mun_cod" value="3">
</span><?php echo $evento->eve_mun_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_com_cod->Visible) { // eve_com_cod ?>
	<tr<?php echo $evento->eve_com_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_com_cod->FldCaption() ?></td>
		<td<?php echo $evento->eve_com_cod->CellAttributes() ?>><span id="el_eve_com_cod">
<select id="x_eve_com_cod" name="x_eve_com_cod" title="<?php echo $evento->eve_com_cod->FldTitle() ?>"<?php echo $evento->eve_com_cod->EditAttributes() ?>>
<?php
if (is_array($evento->eve_com_cod->EditValue)) {
	$arwrk = $evento->eve_com_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($evento->eve_com_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `com_cod`, `com_nom`, '' AS Disp2Fld FROM `comunidad`";
$sWhereWrk = "`com_mun_cod` IN ({filter_value})";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_eve_com_cod" id="s_x_eve_com_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_eve_com_cod" id="lft_x_eve_com_cod" value="3">
</span><?php echo $evento->eve_com_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_lug->Visible) { // eve_lug ?>
	<tr<?php echo $evento->eve_lug->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_lug->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_lug->CellAttributes() ?>><span id="el_eve_lug">
<input type="text" name="x_eve_lug" id="x_eve_lug" title="<?php echo $evento->eve_lug->FldTitle() ?>" size="30" maxlength="150" value="<?php echo $evento->eve_lug->EditValue ?>"<?php echo $evento->eve_lug->EditAttributes() ?>>
</span><?php echo $evento->eve_lug->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_nom->Visible) { // eve_nom ?>
	<tr<?php echo $evento->eve_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_nom->CellAttributes() ?>><span id="el_eve_nom">
<input type="text" name="x_eve_nom" id="x_eve_nom" title="<?php echo $evento->eve_nom->FldTitle() ?>" size="30" maxlength="255" value="<?php echo $evento->eve_nom->EditValue ?>"<?php echo $evento->eve_nom->EditAttributes() ?>>
</span><?php echo $evento->eve_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_des->Visible) { // eve_des ?>
	<tr<?php echo $evento->eve_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_des->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_des->CellAttributes() ?>><span id="el_eve_des">
<textarea name="x_eve_des" id="x_eve_des" title="<?php echo $evento->eve_des->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_des->EditAttributes() ?>><?php echo $evento->eve_des->EditValue ?></textarea>
</span><?php echo $evento->eve_des->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_obj->Visible) { // eve_obj ?>
	<tr<?php echo $evento->eve_obj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_obj->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_obj->CellAttributes() ?>><span id="el_eve_obj">
<textarea name="x_eve_obj" id="x_eve_obj" title="<?php echo $evento->eve_obj->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_obj->EditAttributes() ?>><?php echo $evento->eve_obj->EditValue ?></textarea>
</span><?php echo $evento->eve_obj->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_res->Visible) { // eve_res ?>
	<tr<?php echo $evento->eve_res->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_res->FldCaption() ?></td>
		<td<?php echo $evento->eve_res->CellAttributes() ?>><span id="el_eve_res">
<textarea name="x_eve_res" id="x_eve_res" title="<?php echo $evento->eve_res->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_res->EditAttributes() ?>><?php echo $evento->eve_res->EditValue ?></textarea>
</span><?php echo $evento->eve_res->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_dur->Visible) { // eve_dur ?>
	<tr<?php echo $evento->eve_dur->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dur->FldCaption() ?></td>
		<td<?php echo $evento->eve_dur->CellAttributes() ?>><span id="el_eve_dur">
<input type="text" name="x_eve_dur" id="x_eve_dur" title="<?php echo $evento->eve_dur->FldTitle() ?>" size="30" value="<?php echo $evento->eve_dur->EditValue ?>"<?php echo $evento->eve_dur->EditAttributes() ?>>
</span><?php echo $evento->eve_dur->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fei->Visible) { // eve_fei ?>
	<tr<?php echo $evento->eve_fei->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fei->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_fei->CellAttributes() ?>><span id="el_eve_fei">
<input type="text" name="x_eve_fei" id="x_eve_fei" title="<?php echo $evento->eve_fei->FldTitle() ?>" value="<?php echo $evento->eve_fei->EditValue ?>"<?php echo $evento->eve_fei->EditAttributes() ?>>
&nbsp;<img src="images/calendar.png" id="cal_x_eve_fei" name="cal_x_eve_fei" alt="<?php echo $Language->Phrase("PickDate") ?>" title="<?php echo $Language->Phrase("PickDate") ?>" style="cursor:pointer;cursor:hand;">
<script type="text/javascript">
Calendar.setup({
	inputField: "x_eve_fei", // input field id
	ifFormat: "%d/%m/%Y", // date format
	button: "cal_x_eve_fei" // button id
});
</script>
</span><?php echo $evento->eve_fei->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fef->Visible) { // eve_fef ?>
	<tr<?php echo $evento->eve_fef->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fef->FldCaption() ?></td>
		<td<?php echo $evento->eve_fef->CellAttributes() ?>><span id="el_eve_fef">
<input type="text" name="x_eve_fef" id="x_eve_fef" title="<?php echo $evento->eve_fef->FldTitle() ?>" value="<?php echo $evento->eve_fef->EditValue ?>"<?php echo $evento->eve_fef->EditAttributes() ?>>
</span><?php echo $evento->eve_fef->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_dis->Visible) { // eve_dis ?>
	<tr<?php echo $evento->eve_dis->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dis->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_dis->CellAttributes() ?>><span id="el_eve_dis">
<textarea name="x_eve_dis" id="x_eve_dis" title="<?php echo $evento->eve_dis->FldTitle() ?>" cols="0" rows="0"<?php echo $evento->eve_dis->EditAttributes() ?>><?php echo $evento->eve_dis->EditValue ?></textarea>
</span><?php echo $evento->eve_dis->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_com->Visible) { // eve_com ?>
	<tr<?php echo $evento->eve_com->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_com->FldCaption() ?></td>
		<td<?php echo $evento->eve_com->CellAttributes() ?>><span id="el_eve_com">
<textarea name="x_eve_com" id="x_eve_com" title="<?php echo $evento->eve_com->FldTitle() ?>" cols="35" rows="4"<?php echo $evento->eve_com->EditAttributes() ?>><?php echo $evento->eve_com->EditValue ?></textarea>
</span><?php echo $evento->eve_com->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_hom->Visible) { // eve_hom ?>
	<tr<?php echo $evento->eve_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_hom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_hom->CellAttributes() ?>><span id="el_eve_hom">
<input type="text" name="x_eve_hom" id="x_eve_hom" title="<?php echo $evento->eve_hom->FldTitle() ?>" size="30" value="<?php echo $evento->eve_hom->EditValue ?>"<?php echo $evento->eve_hom->EditAttributes() ?>>
</span><?php echo $evento->eve_hom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_muj->Visible) { // eve_muj ?>
	<tr<?php echo $evento->eve_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_muj->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_muj->CellAttributes() ?>><span id="el_eve_muj">
<input type="text" name="x_eve_muj" id="x_eve_muj" title="<?php echo $evento->eve_muj->FldTitle() ?>" size="30" value="<?php echo $evento->eve_muj->EditValue ?>"<?php echo $evento->eve_muj->EditAttributes() ?>>
</span><?php echo $evento->eve_muj->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_for->Visible) { // eve_for ?>
	<tr<?php echo $evento->eve_for->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_for->FldCaption() ?></td>
		<td<?php echo $evento->eve_for->CellAttributes() ?>><span id="el_eve_for">
<input type="text" name="x_eve_for" id="x_eve_for" title="<?php echo $evento->eve_for->FldTitle() ?>" size="30" maxlength="20" value="<?php echo $evento->eve_for->EditValue ?>"<?php echo $evento->eve_for->EditAttributes() ?>>
</span><?php echo $evento->eve_for->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_dem->Visible) { // eve_dem ?>
	<tr<?php echo $evento->eve_dem->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dem->FldCaption() ?></td>
		<td<?php echo $evento->eve_dem->CellAttributes() ?>><span id="el_eve_dem">
<input type="text" name="x_eve_dem" id="x_eve_dem" title="<?php echo $evento->eve_dem->FldTitle() ?>" size="30" value="<?php echo $evento->eve_dem->EditValue ?>"<?php echo $evento->eve_dem->EditAttributes() ?>>
</span><?php echo $evento->eve_dem->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_sta->Visible) { // eve_sta ?>
	<tr<?php echo $evento->eve_sta->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_sta->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento->eve_sta->CellAttributes() ?>><span id="el_eve_sta">
<select id="x_eve_sta" name="x_eve_sta" title="<?php echo $evento->eve_sta->FldTitle() ?>"<?php echo $evento->eve_sta->EditAttributes() ?>>
<?php
if (is_array($evento->eve_sta->EditValue)) {
	$arwrk = $evento->eve_sta->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($evento->eve_sta->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
</span><?php echo $evento->eve_sta->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_lo1->Visible) { // eve_lo1 ?>
	<tr<?php echo $evento->eve_lo1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_lo1->FldCaption() ?></td>
		<td<?php echo $evento->eve_lo1->CellAttributes() ?>><span id="el_eve_lo1">
<input type="file" name="x_eve_lo1" id="x_eve_lo1" title="<?php echo $evento->eve_lo1->FldTitle() ?>" size="30"<?php echo $evento->eve_lo1->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_lo1->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_tx1->Visible) { // eve_tx1 ?>
	<tr<?php echo $evento->eve_tx1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tx1->FldCaption() ?></td>
		<td<?php echo $evento->eve_tx1->CellAttributes() ?>><span id="el_eve_tx1">
<textarea name="x_eve_tx1" id="x_eve_tx1" title="<?php echo $evento->eve_tx1->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_tx1->EditAttributes() ?>><?php echo $evento->eve_tx1->EditValue ?></textarea>
</span><?php echo $evento->eve_tx1->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_tit->Visible) { // eve_tit ?>
	<tr<?php echo $evento->eve_tit->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tit->FldCaption() ?></td>
		<td<?php echo $evento->eve_tit->CellAttributes() ?>><span id="el_eve_tit">
<input type="text" name="x_eve_tit" id="x_eve_tit" title="<?php echo $evento->eve_tit->FldTitle() ?>" size="30" maxlength="255" value="<?php echo $evento->eve_tit->EditValue ?>"<?php echo $evento->eve_tit->EditAttributes() ?>>
</span><?php echo $evento->eve_tit->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_tx2->Visible) { // eve_tx2 ?>
	<tr<?php echo $evento->eve_tx2->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tx2->FldCaption() ?></td>
		<td<?php echo $evento->eve_tx2->CellAttributes() ?>><span id="el_eve_tx2">
<textarea name="x_eve_tx2" id="x_eve_tx2" title="<?php echo $evento->eve_tx2->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_tx2->EditAttributes() ?>><?php echo $evento->eve_tx2->EditValue ?></textarea>
</span><?php echo $evento->eve_tx2->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_ftx->Visible) { // eve_ftx ?>
	<tr<?php echo $evento->eve_ftx->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_ftx->FldCaption() ?></td>
		<td<?php echo $evento->eve_ftx->CellAttributes() ?>><span id="el_eve_ftx">
<input type="text" name="x_eve_ftx" id="x_eve_ftx" title="<?php echo $evento->eve_ftx->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_ftx->EditValue ?>"<?php echo $evento->eve_ftx->EditAttributes() ?>>
</span><?php echo $evento->eve_ftx->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1_a->Visible) { // eve_fi1_a ?>
	<tr<?php echo $evento->eve_fi1_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_a->CellAttributes() ?>><span id="el_eve_fi1_a">
<input type="text" name="x_eve_fi1_a" id="x_eve_fi1_a" title="<?php echo $evento->eve_fi1_a->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi1_a->EditValue ?>"<?php echo $evento->eve_fi1_a->EditAttributes() ?>>
</span><?php echo $evento->eve_fi1_a->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1_b->Visible) { // eve_fi1_b ?>
	<tr<?php echo $evento->eve_fi1_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_b->CellAttributes() ?>><span id="el_eve_fi1_b">
<input type="text" name="x_eve_fi1_b" id="x_eve_fi1_b" title="<?php echo $evento->eve_fi1_b->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi1_b->EditValue ?>"<?php echo $evento->eve_fi1_b->EditAttributes() ?>>
</span><?php echo $evento->eve_fi1_b->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1_c->Visible) { // eve_fi1_c ?>
	<tr<?php echo $evento->eve_fi1_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_c->CellAttributes() ?>><span id="el_eve_fi1_c">
<input type="text" name="x_eve_fi1_c" id="x_eve_fi1_c" title="<?php echo $evento->eve_fi1_c->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi1_c->EditValue ?>"<?php echo $evento->eve_fi1_c->EditAttributes() ?>>
</span><?php echo $evento->eve_fi1_c->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2_a->Visible) { // eve_fi2_a ?>
	<tr<?php echo $evento->eve_fi2_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_a->CellAttributes() ?>><span id="el_eve_fi2_a">
<input type="text" name="x_eve_fi2_a" id="x_eve_fi2_a" title="<?php echo $evento->eve_fi2_a->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi2_a->EditValue ?>"<?php echo $evento->eve_fi2_a->EditAttributes() ?>>
</span><?php echo $evento->eve_fi2_a->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2_b->Visible) { // eve_fi2_b ?>
	<tr<?php echo $evento->eve_fi2_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_b->CellAttributes() ?>><span id="el_eve_fi2_b">
<input type="text" name="x_eve_fi2_b" id="x_eve_fi2_b" title="<?php echo $evento->eve_fi2_b->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi2_b->EditValue ?>"<?php echo $evento->eve_fi2_b->EditAttributes() ?>>
</span><?php echo $evento->eve_fi2_b->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2_c->Visible) { // eve_fi2_c ?>
	<tr<?php echo $evento->eve_fi2_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_c->CellAttributes() ?>><span id="el_eve_fi2_c">
<input type="text" name="x_eve_fi2_c" id="x_eve_fi2_c" title="<?php echo $evento->eve_fi2_c->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi2_c->EditValue ?>"<?php echo $evento->eve_fi2_c->EditAttributes() ?>>
</span><?php echo $evento->eve_fi2_c->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3_a->Visible) { // eve_fi3_a ?>
	<tr<?php echo $evento->eve_fi3_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_a->CellAttributes() ?>><span id="el_eve_fi3_a">
<input type="text" name="x_eve_fi3_a" id="x_eve_fi3_a" title="<?php echo $evento->eve_fi3_a->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi3_a->EditValue ?>"<?php echo $evento->eve_fi3_a->EditAttributes() ?>>
</span><?php echo $evento->eve_fi3_a->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3_b->Visible) { // eve_fi3_b ?>
	<tr<?php echo $evento->eve_fi3_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_b->CellAttributes() ?>><span id="el_eve_fi3_b">
<input type="text" name="x_eve_fi3_b" id="x_eve_fi3_b" title="<?php echo $evento->eve_fi3_b->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi3_b->EditValue ?>"<?php echo $evento->eve_fi3_b->EditAttributes() ?>>
</span><?php echo $evento->eve_fi3_b->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3_c->Visible) { // eve_fi3_c ?>
	<tr<?php echo $evento->eve_fi3_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_c->CellAttributes() ?>><span id="el_eve_fi3_c">
<input type="text" name="x_eve_fi3_c" id="x_eve_fi3_c" title="<?php echo $evento->eve_fi3_c->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi3_c->EditValue ?>"<?php echo $evento->eve_fi3_c->EditAttributes() ?>>
</span><?php echo $evento->eve_fi3_c->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1->Visible) { // eve_fi1 ?>
	<tr<?php echo $evento->eve_fi1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1->CellAttributes() ?>><span id="el_eve_fi1">
<input type="file" name="x_eve_fi1" id="x_eve_fi1" title="<?php echo $evento->eve_fi1->FldTitle() ?>" size="30"<?php echo $evento->eve_fi1->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_fi1->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2->Visible) { // eve_fi2 ?>
	<tr<?php echo $evento->eve_fi2->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2->CellAttributes() ?>><span id="el_eve_fi2">
<input type="file" name="x_eve_fi2" id="x_eve_fi2" title="<?php echo $evento->eve_fi2->FldTitle() ?>" size="30"<?php echo $evento->eve_fi2->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_fi2->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3->Visible) { // eve_fi3 ?>
	<tr<?php echo $evento->eve_fi3->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3->CellAttributes() ?>><span id="el_eve_fi3">
<input type="file" name="x_eve_fi3" id="x_eve_fi3" title="<?php echo $evento->eve_fi3->FldTitle() ?>" size="30"<?php echo $evento->eve_fi3->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_fi3->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("AddBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--
ew_UpdateOpts([['x_eve_prv_cod','x_eve_dep_cod',false],
['x_eve_mun_cod','x_eve_prv_cod',false],
['x_eve_com_cod','x_eve_mun_cod',false]]);

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$evento_add->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'evento';

	// Page object name
	var $PageObjName = 'evento_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $evento;
		if ($evento->UseTokenInUrl) $PageUrl .= "t=" . $evento->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $evento;
		if ($evento->UseTokenInUrl) {
			if ($objForm)
				return ($evento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($evento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cevento_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento)
		$GLOBALS["evento"] = new cevento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'evento', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $evento;

		// Create form object
		$objForm = new cFormObj();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $sDbMasterFilter = "";
	var $sDbDetailFilter = "";
	var $lPriv = 0;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $evento;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["eve_cod"] != "") {
		  $evento->eve_cod->setQueryStringValue($_GET["eve_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $evento->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->GetUploadFiles(); // Get upload files
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$evento->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $evento->CurrentAction = "C"; // Copy record
		  } else {
		    $evento->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($evento->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("eventolist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$evento->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $evento->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$evento->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $evento;

		// Get upload data
			if ($evento->eve_lo1->Upload->UploadFile()) {

				// No action required
			} else {
				echo $evento->eve_lo1->Upload->Message;
				$this->Page_Terminate();
				exit();
			}
			if ($evento->eve_fi1->Upload->UploadFile()) {

				// No action required
			} else {
				echo $evento->eve_fi1->Upload->Message;
				$this->Page_Terminate();
				exit();
			}
			if ($evento->eve_fi2->Upload->UploadFile()) {

				// No action required
			} else {
				echo $evento->eve_fi2->Upload->Message;
				$this->Page_Terminate();
				exit();
			}
			if ($evento->eve_fi3->Upload->UploadFile()) {

				// No action required
			} else {
				echo $evento->eve_fi3->Upload->Message;
				$this->Page_Terminate();
				exit();
			}
	}

	// Load default values
	function LoadDefaultValues() {
		global $evento;
		$evento->eve_dur->CurrentValue = 0.00;
		$evento->eve_hom->CurrentValue = 0;
		$evento->eve_muj->CurrentValue = 0;
		$evento->eve_dem->CurrentValue = 0;
		$evento->eve_sta->CurrentValue = 0;
		$evento->eve_lo1->CurrentValue = NULL; // Clear file related field
		$evento->eve_fi1->CurrentValue = NULL; // Clear file related field
		$evento->eve_fi2->CurrentValue = NULL; // Clear file related field
		$evento->eve_fi3->CurrentValue = NULL; // Clear file related field
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $evento;
		$evento->eve_dep_cod->setFormValue($objForm->GetValue("x_eve_dep_cod"));
		$evento->eve_prv_cod->setFormValue($objForm->GetValue("x_eve_prv_cod"));
		$evento->eve_mun_cod->setFormValue($objForm->GetValue("x_eve_mun_cod"));
		$evento->eve_com_cod->setFormValue($objForm->GetValue("x_eve_com_cod"));
		$evento->eve_lug->setFormValue($objForm->GetValue("x_eve_lug"));
		$evento->eve_nom->setFormValue($objForm->GetValue("x_eve_nom"));
		$evento->eve_des->setFormValue($objForm->GetValue("x_eve_des"));
		$evento->eve_obj->setFormValue($objForm->GetValue("x_eve_obj"));
		$evento->eve_res->setFormValue($objForm->GetValue("x_eve_res"));
		$evento->eve_dur->setFormValue($objForm->GetValue("x_eve_dur"));
		$evento->eve_fei->setFormValue($objForm->GetValue("x_eve_fei"));
		$evento->eve_fei->CurrentValue = ew_UnFormatDateTime($evento->eve_fei->CurrentValue, 7);
		$evento->eve_fef->setFormValue($objForm->GetValue("x_eve_fef"));
		$evento->eve_fef->CurrentValue = ew_UnFormatDateTime($evento->eve_fef->CurrentValue, 7);
		$evento->eve_dis->setFormValue($objForm->GetValue("x_eve_dis"));
		$evento->eve_com->setFormValue($objForm->GetValue("x_eve_com"));
		$evento->eve_hom->setFormValue($objForm->GetValue("x_eve_hom"));
		$evento->eve_muj->setFormValue($objForm->GetValue("x_eve_muj"));
		$evento->eve_for->setFormValue($objForm->GetValue("x_eve_for"));
		$evento->eve_dem->setFormValue($objForm->GetValue("x_eve_dem"));
		$evento->eve_sta->setFormValue($objForm->GetValue("x_eve_sta"));
		$evento->eve_tx1->setFormValue($objForm->GetValue("x_eve_tx1"));
		$evento->eve_tit->setFormValue($objForm->GetValue("x_eve_tit"));
		$evento->eve_tx2->setFormValue($objForm->GetValue("x_eve_tx2"));
		$evento->eve_ftx->setFormValue($objForm->GetValue("x_eve_ftx"));
		$evento->eve_fi1_a->setFormValue($objForm->GetValue("x_eve_fi1_a"));
		$evento->eve_fi1_b->setFormValue($objForm->GetValue("x_eve_fi1_b"));
		$evento->eve_fi1_c->setFormValue($objForm->GetValue("x_eve_fi1_c"));
		$evento->eve_fi2_a->setFormValue($objForm->GetValue("x_eve_fi2_a"));
		$evento->eve_fi2_b->setFormValue($objForm->GetValue("x_eve_fi2_b"));
		$evento->eve_fi2_c->setFormValue($objForm->GetValue("x_eve_fi2_c"));
		$evento->eve_fi3_a->setFormValue($objForm->GetValue("x_eve_fi3_a"));
		$evento->eve_fi3_b->setFormValue($objForm->GetValue("x_eve_fi3_b"));
		$evento->eve_fi3_c->setFormValue($objForm->GetValue("x_eve_fi3_c"));
		$evento->eve_cod->setFormValue($objForm->GetValue("x_eve_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $evento;
		$evento->eve_cod->CurrentValue = $evento->eve_cod->FormValue;
		$evento->eve_dep_cod->CurrentValue = $evento->eve_dep_cod->FormValue;
		$evento->eve_prv_cod->CurrentValue = $evento->eve_prv_cod->FormValue;
		$evento->eve_mun_cod->CurrentValue = $evento->eve_mun_cod->FormValue;
		$evento->eve_com_cod->CurrentValue = $evento->eve_com_cod->FormValue;
		$evento->eve_lug->CurrentValue = $evento->eve_lug->FormValue;
		$evento->eve_nom->CurrentValue = $evento->eve_nom->FormValue;
		$evento->eve_des->CurrentValue = $evento->eve_des->FormValue;
		$evento->eve_obj->CurrentValue = $evento->eve_obj->FormValue;
		$evento->eve_res->CurrentValue = $evento->eve_res->FormValue;
		$evento->eve_dur->CurrentValue = $evento->eve_dur->FormValue;
		$evento->eve_fei->CurrentValue = $evento->eve_fei->FormValue;
		$evento->eve_fei->CurrentValue = ew_UnFormatDateTime($evento->eve_fei->CurrentValue, 7);
		$evento->eve_fef->CurrentValue = $evento->eve_fef->FormValue;
		$evento->eve_fef->CurrentValue = ew_UnFormatDateTime($evento->eve_fef->CurrentValue, 7);
		$evento->eve_dis->CurrentValue = $evento->eve_dis->FormValue;
		$evento->eve_com->CurrentValue = $evento->eve_com->FormValue;
		$evento->eve_hom->CurrentValue = $evento->eve_hom->FormValue;
		$evento->eve_muj->CurrentValue = $evento->eve_muj->FormValue;
		$evento->eve_for->CurrentValue = $evento->eve_for->FormValue;
		$evento->eve_dem->CurrentValue = $evento->eve_dem->FormValue;
		$evento->eve_sta->CurrentValue = $evento->eve_sta->FormValue;
		$evento->eve_tx1->CurrentValue = $evento->eve_tx1->FormValue;
		$evento->eve_tit->CurrentValue = $evento->eve_tit->FormValue;
		$evento->eve_tx2->CurrentValue = $evento->eve_tx2->FormValue;
		$evento->eve_ftx->CurrentValue = $evento->eve_ftx->FormValue;
		$evento->eve_fi1_a->CurrentValue = $evento->eve_fi1_a->FormValue;
		$evento->eve_fi1_b->CurrentValue = $evento->eve_fi1_b->FormValue;
		$evento->eve_fi1_c->CurrentValue = $evento->eve_fi1_c->FormValue;
		$evento->eve_fi2_a->CurrentValue = $evento->eve_fi2_a->FormValue;
		$evento->eve_fi2_b->CurrentValue = $evento->eve_fi2_b->FormValue;
		$evento->eve_fi2_c->CurrentValue = $evento->eve_fi2_c->FormValue;
		$evento->eve_fi3_a->CurrentValue = $evento->eve_fi3_a->FormValue;
		$evento->eve_fi3_b->CurrentValue = $evento->eve_fi3_b->FormValue;
		$evento->eve_fi3_c->CurrentValue = $evento->eve_fi3_c->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $evento;
		$sFilter = $evento->KeyFilter();

		// Call Row Selecting event
		$evento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$evento->CurrentFilter = $sFilter;
		$sSql = $evento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$evento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $evento;
		$evento->eve_cod->setDbValue($rs->fields('eve_cod'));
		$evento->eve_evt_cod->setDbValue($rs->fields('eve_evt_cod'));
		$evento->eve_dep_cod->setDbValue($rs->fields('eve_dep_cod'));
		$evento->eve_prv_cod->setDbValue($rs->fields('eve_prv_cod'));
		$evento->eve_mun_cod->setDbValue($rs->fields('eve_mun_cod'));
		$evento->eve_com_cod->setDbValue($rs->fields('eve_com_cod'));
		$evento->eve_lug->setDbValue($rs->fields('eve_lug'));
		$evento->eve_nom->setDbValue($rs->fields('eve_nom'));
		$evento->eve_des->setDbValue($rs->fields('eve_des'));
		$evento->eve_obj->setDbValue($rs->fields('eve_obj'));
		$evento->eve_res->setDbValue($rs->fields('eve_res'));
		$evento->eve_dur->setDbValue($rs->fields('eve_dur'));
		$evento->eve_fei->setDbValue($rs->fields('eve_fei'));
		$evento->eve_fef->setDbValue($rs->fields('eve_fef'));
		$evento->eve_dis->setDbValue($rs->fields('eve_dis'));
		$evento->eve_com->setDbValue($rs->fields('eve_com'));
		$evento->eve_hom->setDbValue($rs->fields('eve_hom'));
		$evento->eve_muj->setDbValue($rs->fields('eve_muj'));
		$evento->eve_for->setDbValue($rs->fields('eve_for'));
		$evento->eve_dem->setDbValue($rs->fields('eve_dem'));
		$evento->eve_sta->setDbValue($rs->fields('eve_sta'));
		$evento->eve_lo1->Upload->DbValue = $rs->fields('eve_lo1');
		$evento->eve_tx1->setDbValue($rs->fields('eve_tx1'));
		$evento->eve_tit->setDbValue($rs->fields('eve_tit'));
		$evento->eve_tx2->setDbValue($rs->fields('eve_tx2'));
		$evento->eve_ftx->setDbValue($rs->fields('eve_ftx'));
		$evento->eve_fi1_a->setDbValue($rs->fields('eve_fi1_a'));
		$evento->eve_fi1_b->setDbValue($rs->fields('eve_fi1_b'));
		$evento->eve_fi1_c->setDbValue($rs->fields('eve_fi1_c'));
		$evento->eve_fi2_a->setDbValue($rs->fields('eve_fi2_a'));
		$evento->eve_fi2_b->setDbValue($rs->fields('eve_fi2_b'));
		$evento->eve_fi2_c->setDbValue($rs->fields('eve_fi2_c'));
		$evento->eve_fi3_a->setDbValue($rs->fields('eve_fi3_a'));
		$evento->eve_fi3_b->setDbValue($rs->fields('eve_fi3_b'));
		$evento->eve_fi3_c->setDbValue($rs->fields('eve_fi3_c'));
		$evento->eve_fi1->Upload->DbValue = $rs->fields('eve_fi1');
		$evento->eve_fi2->Upload->DbValue = $rs->fields('eve_fi2');
		$evento->eve_fi3->Upload->DbValue = $rs->fields('eve_fi3');
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $evento;

		// Initialize URLs
		// Call Row_Rendering event

		$evento->Row_Rendering();

		// Common render codes for all row types
		// eve_dep_cod

		$evento->eve_dep_cod->CellCssStyle = ""; $evento->eve_dep_cod->CellCssClass = "";
		$evento->eve_dep_cod->CellAttrs = array(); $evento->eve_dep_cod->ViewAttrs = array(); $evento->eve_dep_cod->EditAttrs = array();

		// eve_prv_cod
		$evento->eve_prv_cod->CellCssStyle = ""; $evento->eve_prv_cod->CellCssClass = "";
		$evento->eve_prv_cod->CellAttrs = array(); $evento->eve_prv_cod->ViewAttrs = array(); $evento->eve_prv_cod->EditAttrs = array();

		// eve_mun_cod
		$evento->eve_mun_cod->CellCssStyle = ""; $evento->eve_mun_cod->CellCssClass = "";
		$evento->eve_mun_cod->CellAttrs = array(); $evento->eve_mun_cod->ViewAttrs = array(); $evento->eve_mun_cod->EditAttrs = array();

		// eve_com_cod
		$evento->eve_com_cod->CellCssStyle = ""; $evento->eve_com_cod->CellCssClass = "";
		$evento->eve_com_cod->CellAttrs = array(); $evento->eve_com_cod->ViewAttrs = array(); $evento->eve_com_cod->EditAttrs = array();

		// eve_lug
		$evento->eve_lug->CellCssStyle = ""; $evento->eve_lug->CellCssClass = "";
		$evento->eve_lug->CellAttrs = array(); $evento->eve_lug->ViewAttrs = array(); $evento->eve_lug->EditAttrs = array();

		// eve_nom
		$evento->eve_nom->CellCssStyle = ""; $evento->eve_nom->CellCssClass = "";
		$evento->eve_nom->CellAttrs = array(); $evento->eve_nom->ViewAttrs = array(); $evento->eve_nom->EditAttrs = array();

		// eve_des
		$evento->eve_des->CellCssStyle = ""; $evento->eve_des->CellCssClass = "";
		$evento->eve_des->CellAttrs = array(); $evento->eve_des->ViewAttrs = array(); $evento->eve_des->EditAttrs = array();

		// eve_obj
		$evento->eve_obj->CellCssStyle = ""; $evento->eve_obj->CellCssClass = "";
		$evento->eve_obj->CellAttrs = array(); $evento->eve_obj->ViewAttrs = array(); $evento->eve_obj->EditAttrs = array();

		// eve_res
		$evento->eve_res->CellCssStyle = ""; $evento->eve_res->CellCssClass = "";
		$evento->eve_res->CellAttrs = array(); $evento->eve_res->ViewAttrs = array(); $evento->eve_res->EditAttrs = array();

		// eve_dur
		$evento->eve_dur->CellCssStyle = ""; $evento->eve_dur->CellCssClass = "";
		$evento->eve_dur->CellAttrs = array(); $evento->eve_dur->ViewAttrs = array(); $evento->eve_dur->EditAttrs = array();

		// eve_fei
		$evento->eve_fei->CellCssStyle = ""; $evento->eve_fei->CellCssClass = "";
		$evento->eve_fei->CellAttrs = array(); $evento->eve_fei->ViewAttrs = array(); $evento->eve_fei->EditAttrs = array();

		// eve_fef
		$evento->eve_fef->CellCssStyle = ""; $evento->eve_fef->CellCssClass = "";
		$evento->eve_fef->CellAttrs = array(); $evento->eve_fef->ViewAttrs = array(); $evento->eve_fef->EditAttrs = array();

		// eve_dis
		$evento->eve_dis->CellCssStyle = ""; $evento->eve_dis->CellCssClass = "";
		$evento->eve_dis->CellAttrs = array(); $evento->eve_dis->ViewAttrs = array(); $evento->eve_dis->EditAttrs = array();

		// eve_com
		$evento->eve_com->CellCssStyle = ""; $evento->eve_com->CellCssClass = "";
		$evento->eve_com->CellAttrs = array(); $evento->eve_com->ViewAttrs = array(); $evento->eve_com->EditAttrs = array();

		// eve_hom
		$evento->eve_hom->CellCssStyle = ""; $evento->eve_hom->CellCssClass = "";
		$evento->eve_hom->CellAttrs = array(); $evento->eve_hom->ViewAttrs = array(); $evento->eve_hom->EditAttrs = array();

		// eve_muj
		$evento->eve_muj->CellCssStyle = ""; $evento->eve_muj->CellCssClass = "";
		$evento->eve_muj->CellAttrs = array(); $evento->eve_muj->ViewAttrs = array(); $evento->eve_muj->EditAttrs = array();

		// eve_for
		$evento->eve_for->CellCssStyle = ""; $evento->eve_for->CellCssClass = "";
		$evento->eve_for->CellAttrs = array(); $evento->eve_for->ViewAttrs = array(); $evento->eve_for->EditAttrs = array();

		// eve_dem
		$evento->eve_dem->CellCssStyle = ""; $evento->eve_dem->CellCssClass = "";
		$evento->eve_dem->CellAttrs = array(); $evento->eve_dem->ViewAttrs = array(); $evento->eve_dem->EditAttrs = array();

		// eve_sta
		$evento->eve_sta->CellCssStyle = ""; $evento->eve_sta->CellCssClass = "";
		$evento->eve_sta->CellAttrs = array(); $evento->eve_sta->ViewAttrs = array(); $evento->eve_sta->EditAttrs = array();

		// eve_lo1
		$evento->eve_lo1->CellCssStyle = ""; $evento->eve_lo1->CellCssClass = "";
		$evento->eve_lo1->CellAttrs = array(); $evento->eve_lo1->ViewAttrs = array(); $evento->eve_lo1->EditAttrs = array();

		// eve_tx1
		$evento->eve_tx1->CellCssStyle = ""; $evento->eve_tx1->CellCssClass = "";
		$evento->eve_tx1->CellAttrs = array(); $evento->eve_tx1->ViewAttrs = array(); $evento->eve_tx1->EditAttrs = array();

		// eve_tit
		$evento->eve_tit->CellCssStyle = ""; $evento->eve_tit->CellCssClass = "";
		$evento->eve_tit->CellAttrs = array(); $evento->eve_tit->ViewAttrs = array(); $evento->eve_tit->EditAttrs = array();

		// eve_tx2
		$evento->eve_tx2->CellCssStyle = ""; $evento->eve_tx2->CellCssClass = "";
		$evento->eve_tx2->CellAttrs = array(); $evento->eve_tx2->ViewAttrs = array(); $evento->eve_tx2->EditAttrs = array();

		// eve_ftx
		$evento->eve_ftx->CellCssStyle = ""; $evento->eve_ftx->CellCssClass = "";
		$evento->eve_ftx->CellAttrs = array(); $evento->eve_ftx->ViewAttrs = array(); $evento->eve_ftx->EditAttrs = array();

		// eve_fi1_a
		$evento->eve_fi1_a->CellCssStyle = ""; $evento->eve_fi1_a->CellCssClass = "";
		$evento->eve_fi1_a->CellAttrs = array(); $evento->eve_fi1_a->ViewAttrs = array(); $evento->eve_fi1_a->EditAttrs = array();

		// eve_fi1_b
		$evento->eve_fi1_b->CellCssStyle = ""; $evento->eve_fi1_b->CellCssClass = "";
		$evento->eve_fi1_b->CellAttrs = array(); $evento->eve_fi1_b->ViewAttrs = array(); $evento->eve_fi1_b->EditAttrs = array();

		// eve_fi1_c
		$evento->eve_fi1_c->CellCssStyle = ""; $evento->eve_fi1_c->CellCssClass = "";
		$evento->eve_fi1_c->CellAttrs = array(); $evento->eve_fi1_c->ViewAttrs = array(); $evento->eve_fi1_c->EditAttrs = array();

		// eve_fi2_a
		$evento->eve_fi2_a->CellCssStyle = ""; $evento->eve_fi2_a->CellCssClass = "";
		$evento->eve_fi2_a->CellAttrs = array(); $evento->eve_fi2_a->ViewAttrs = array(); $evento->eve_fi2_a->EditAttrs = array();

		// eve_fi2_b
		$evento->eve_fi2_b->CellCssStyle = ""; $evento->eve_fi2_b->CellCssClass = "";
		$evento->eve_fi2_b->CellAttrs = array(); $evento->eve_fi2_b->ViewAttrs = array(); $evento->eve_fi2_b->EditAttrs = array();

		// eve_fi2_c
		$evento->eve_fi2_c->CellCssStyle = ""; $evento->eve_fi2_c->CellCssClass = "";
		$evento->eve_fi2_c->CellAttrs = array(); $evento->eve_fi2_c->ViewAttrs = array(); $evento->eve_fi2_c->EditAttrs = array();

		// eve_fi3_a
		$evento->eve_fi3_a->CellCssStyle = ""; $evento->eve_fi3_a->CellCssClass = "";
		$evento->eve_fi3_a->CellAttrs = array(); $evento->eve_fi3_a->ViewAttrs = array(); $evento->eve_fi3_a->EditAttrs = array();

		// eve_fi3_b
		$evento->eve_fi3_b->CellCssStyle = ""; $evento->eve_fi3_b->CellCssClass = "";
		$evento->eve_fi3_b->CellAttrs = array(); $evento->eve_fi3_b->ViewAttrs = array(); $evento->eve_fi3_b->EditAttrs = array();

		// eve_fi3_c
		$evento->eve_fi3_c->CellCssStyle = ""; $evento->eve_fi3_c->CellCssClass = "";
		$evento->eve_fi3_c->CellAttrs = array(); $evento->eve_fi3_c->ViewAttrs = array(); $evento->eve_fi3_c->EditAttrs = array();

		// eve_fi1
		$evento->eve_fi1->CellCssStyle = ""; $evento->eve_fi1->CellCssClass = "";
		$evento->eve_fi1->CellAttrs = array(); $evento->eve_fi1->ViewAttrs = array(); $evento->eve_fi1->EditAttrs = array();

		// eve_fi2
		$evento->eve_fi2->CellCssStyle = ""; $evento->eve_fi2->CellCssClass = "";
		$evento->eve_fi2->CellAttrs = array(); $evento->eve_fi2->ViewAttrs = array(); $evento->eve_fi2->EditAttrs = array();

		// eve_fi3
		$evento->eve_fi3->CellCssStyle = ""; $evento->eve_fi3->CellCssClass = "";
		$evento->eve_fi3->CellAttrs = array(); $evento->eve_fi3->ViewAttrs = array(); $evento->eve_fi3->EditAttrs = array();
		if ($evento->RowType == EW_ROWTYPE_VIEW) { // View row

			// eve_dep_cod
			if (strval($evento->eve_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($evento->eve_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$evento->eve_dep_cod->ViewValue = $evento->eve_dep_cod->CurrentValue;
				}
			} else {
				$evento->eve_dep_cod->ViewValue = NULL;
			}
			$evento->eve_dep_cod->CssStyle = "";
			$evento->eve_dep_cod->CssClass = "";
			$evento->eve_dep_cod->ViewCustomAttributes = "";

			// eve_prv_cod
			if (strval($evento->eve_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($evento->eve_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$evento->eve_prv_cod->ViewValue = $evento->eve_prv_cod->CurrentValue;
				}
			} else {
				$evento->eve_prv_cod->ViewValue = NULL;
			}
			$evento->eve_prv_cod->CssStyle = "";
			$evento->eve_prv_cod->CssClass = "";
			$evento->eve_prv_cod->ViewCustomAttributes = "";

			// eve_mun_cod
			if (strval($evento->eve_mun_cod->CurrentValue) <> "") {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($evento->eve_mun_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `mun_nom` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_mun_cod->ViewValue = $rswrk->fields('mun_nom');
					$rswrk->Close();
				} else {
					$evento->eve_mun_cod->ViewValue = $evento->eve_mun_cod->CurrentValue;
				}
			} else {
				$evento->eve_mun_cod->ViewValue = NULL;
			}
			$evento->eve_mun_cod->CssStyle = "";
			$evento->eve_mun_cod->CssClass = "";
			$evento->eve_mun_cod->ViewCustomAttributes = "";

			// eve_com_cod
			if (strval($evento->eve_com_cod->CurrentValue) <> "") {
				$sFilterWrk = "`com_cod` = '" . ew_AdjustSql($evento->eve_com_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `com_nom` FROM `comunidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_com_cod->ViewValue = $rswrk->fields('com_nom');
					$rswrk->Close();
				} else {
					$evento->eve_com_cod->ViewValue = $evento->eve_com_cod->CurrentValue;
				}
			} else {
				$evento->eve_com_cod->ViewValue = NULL;
			}
			$evento->eve_com_cod->CssStyle = "";
			$evento->eve_com_cod->CssClass = "";
			$evento->eve_com_cod->ViewCustomAttributes = "";

			// eve_lug
			$evento->eve_lug->ViewValue = $evento->eve_lug->CurrentValue;
			$evento->eve_lug->CssStyle = "";
			$evento->eve_lug->CssClass = "";
			$evento->eve_lug->ViewCustomAttributes = "";

			// eve_nom
			$evento->eve_nom->ViewValue = $evento->eve_nom->CurrentValue;
			$evento->eve_nom->CssStyle = "";
			$evento->eve_nom->CssClass = "";
			$evento->eve_nom->ViewCustomAttributes = "";

			// eve_des
			$evento->eve_des->ViewValue = $evento->eve_des->CurrentValue;
			$evento->eve_des->CssStyle = "";
			$evento->eve_des->CssClass = "";
			$evento->eve_des->ViewCustomAttributes = "";

			// eve_obj
			$evento->eve_obj->ViewValue = $evento->eve_obj->CurrentValue;
			$evento->eve_obj->CssStyle = "";
			$evento->eve_obj->CssClass = "";
			$evento->eve_obj->ViewCustomAttributes = "";

			// eve_res
			$evento->eve_res->ViewValue = $evento->eve_res->CurrentValue;
			$evento->eve_res->CssStyle = "";
			$evento->eve_res->CssClass = "";
			$evento->eve_res->ViewCustomAttributes = "";

			// eve_dur
			$evento->eve_dur->ViewValue = $evento->eve_dur->CurrentValue;
			$evento->eve_dur->CssStyle = "";
			$evento->eve_dur->CssClass = "";
			$evento->eve_dur->ViewCustomAttributes = "";

			// eve_fei
			$evento->eve_fei->ViewValue = $evento->eve_fei->CurrentValue;
			$evento->eve_fei->ViewValue = ew_FormatDateTime($evento->eve_fei->ViewValue, 7);
			$evento->eve_fei->CssStyle = "";
			$evento->eve_fei->CssClass = "";
			$evento->eve_fei->ViewCustomAttributes = "";

			// eve_fef
			$evento->eve_fef->ViewValue = $evento->eve_fef->CurrentValue;
			$evento->eve_fef->ViewValue = ew_FormatDateTime($evento->eve_fef->ViewValue, 7);
			$evento->eve_fef->CssStyle = "";
			$evento->eve_fef->CssClass = "";
			$evento->eve_fef->ViewCustomAttributes = "";

			// eve_dis
			$evento->eve_dis->ViewValue = $evento->eve_dis->CurrentValue;
			$evento->eve_dis->CssStyle = "";
			$evento->eve_dis->CssClass = "";
			$evento->eve_dis->ViewCustomAttributes = "";

			// eve_com
			$evento->eve_com->ViewValue = $evento->eve_com->CurrentValue;
			$evento->eve_com->CssStyle = "";
			$evento->eve_com->CssClass = "";
			$evento->eve_com->ViewCustomAttributes = "";

			// eve_hom
			$evento->eve_hom->ViewValue = $evento->eve_hom->CurrentValue;
			$evento->eve_hom->CssStyle = "";
			$evento->eve_hom->CssClass = "";
			$evento->eve_hom->ViewCustomAttributes = "";

			// eve_muj
			$evento->eve_muj->ViewValue = $evento->eve_muj->CurrentValue;
			$evento->eve_muj->CssStyle = "";
			$evento->eve_muj->CssClass = "";
			$evento->eve_muj->ViewCustomAttributes = "";

			// eve_for
			$evento->eve_for->ViewValue = $evento->eve_for->CurrentValue;
			$evento->eve_for->CssStyle = "";
			$evento->eve_for->CssClass = "";
			$evento->eve_for->ViewCustomAttributes = "";

			// eve_dem
			$evento->eve_dem->ViewValue = $evento->eve_dem->CurrentValue;
			$evento->eve_dem->CssStyle = "";
			$evento->eve_dem->CssClass = "";
			$evento->eve_dem->ViewCustomAttributes = "";

			// eve_sta
			if (strval($evento->eve_sta->CurrentValue) <> "") {
				switch ($evento->eve_sta->CurrentValue) {
					case "0":
						$evento->eve_sta->ViewValue = "Vigente";
						break;
					case "1":
						$evento->eve_sta->ViewValue = "Receso";
						break;
					case "2":
						$evento->eve_sta->ViewValue = "Cancelado";
						break;
					case "3":
						$evento->eve_sta->ViewValue = "Completado";
						break;
					default:
						$evento->eve_sta->ViewValue = $evento->eve_sta->CurrentValue;
				}
			} else {
				$evento->eve_sta->ViewValue = NULL;
			}
			$evento->eve_sta->CssStyle = "";
			$evento->eve_sta->CssClass = "";
			$evento->eve_sta->ViewCustomAttributes = "";

			// eve_lo1
			if (!ew_Empty($evento->eve_lo1->Upload->DbValue)) {
				$evento->eve_lo1->ViewValue = $evento->eve_lo1->Upload->DbValue;
				$evento->eve_lo1->ImageWidth = 120;
				$evento->eve_lo1->ImageHeight = 0;
				$evento->eve_lo1->ImageAlt = $evento->eve_lo1->FldAlt();
			} else {
				$evento->eve_lo1->ViewValue = "";
			}
			$evento->eve_lo1->CssStyle = "";
			$evento->eve_lo1->CssClass = "";
			$evento->eve_lo1->ViewCustomAttributes = "";

			// eve_tx1
			$evento->eve_tx1->ViewValue = $evento->eve_tx1->CurrentValue;
			$evento->eve_tx1->CssStyle = "";
			$evento->eve_tx1->CssClass = "";
			$evento->eve_tx1->ViewCustomAttributes = "";

			// eve_tit
			$evento->eve_tit->ViewValue = $evento->eve_tit->CurrentValue;
			$evento->eve_tit->CssStyle = "";
			$evento->eve_tit->CssClass = "";
			$evento->eve_tit->ViewCustomAttributes = "";

			// eve_tx2
			$evento->eve_tx2->ViewValue = $evento->eve_tx2->CurrentValue;
			$evento->eve_tx2->CssStyle = "";
			$evento->eve_tx2->CssClass = "";
			$evento->eve_tx2->ViewCustomAttributes = "";

			// eve_ftx
			$evento->eve_ftx->ViewValue = $evento->eve_ftx->CurrentValue;
			$evento->eve_ftx->CssStyle = "";
			$evento->eve_ftx->CssClass = "";
			$evento->eve_ftx->ViewCustomAttributes = "";

			// eve_fi1_a
			$evento->eve_fi1_a->ViewValue = $evento->eve_fi1_a->CurrentValue;
			$evento->eve_fi1_a->CssStyle = "";
			$evento->eve_fi1_a->CssClass = "";
			$evento->eve_fi1_a->ViewCustomAttributes = "";

			// eve_fi1_b
			$evento->eve_fi1_b->ViewValue = $evento->eve_fi1_b->CurrentValue;
			$evento->eve_fi1_b->CssStyle = "";
			$evento->eve_fi1_b->CssClass = "";
			$evento->eve_fi1_b->ViewCustomAttributes = "";

			// eve_fi1_c
			$evento->eve_fi1_c->ViewValue = $evento->eve_fi1_c->CurrentValue;
			$evento->eve_fi1_c->CssStyle = "";
			$evento->eve_fi1_c->CssClass = "";
			$evento->eve_fi1_c->ViewCustomAttributes = "";

			// eve_fi2_a
			$evento->eve_fi2_a->ViewValue = $evento->eve_fi2_a->CurrentValue;
			$evento->eve_fi2_a->CssStyle = "";
			$evento->eve_fi2_a->CssClass = "";
			$evento->eve_fi2_a->ViewCustomAttributes = "";

			// eve_fi2_b
			$evento->eve_fi2_b->ViewValue = $evento->eve_fi2_b->CurrentValue;
			$evento->eve_fi2_b->CssStyle = "";
			$evento->eve_fi2_b->CssClass = "";
			$evento->eve_fi2_b->ViewCustomAttributes = "";

			// eve_fi2_c
			$evento->eve_fi2_c->ViewValue = $evento->eve_fi2_c->CurrentValue;
			$evento->eve_fi2_c->CssStyle = "";
			$evento->eve_fi2_c->CssClass = "";
			$evento->eve_fi2_c->ViewCustomAttributes = "";

			// eve_fi3_a
			$evento->eve_fi3_a->ViewValue = $evento->eve_fi3_a->CurrentValue;
			$evento->eve_fi3_a->CssStyle = "";
			$evento->eve_fi3_a->CssClass = "";
			$evento->eve_fi3_a->ViewCustomAttributes = "";

			// eve_fi3_b
			$evento->eve_fi3_b->ViewValue = $evento->eve_fi3_b->CurrentValue;
			$evento->eve_fi3_b->CssStyle = "";
			$evento->eve_fi3_b->CssClass = "";
			$evento->eve_fi3_b->ViewCustomAttributes = "";

			// eve_fi3_c
			$evento->eve_fi3_c->ViewValue = $evento->eve_fi3_c->CurrentValue;
			$evento->eve_fi3_c->CssStyle = "";
			$evento->eve_fi3_c->CssClass = "";
			$evento->eve_fi3_c->ViewCustomAttributes = "";

			// eve_fi1
			if (!ew_Empty($evento->eve_fi1->Upload->DbValue)) {
				$evento->eve_fi1->ViewValue = $evento->eve_fi1->Upload->DbValue;
				$evento->eve_fi1->ImageWidth = 120;
				$evento->eve_fi1->ImageHeight = 0;
				$evento->eve_fi1->ImageAlt = $evento->eve_fi1->FldAlt();
			} else {
				$evento->eve_fi1->ViewValue = "";
			}
			$evento->eve_fi1->CssStyle = "";
			$evento->eve_fi1->CssClass = "";
			$evento->eve_fi1->ViewCustomAttributes = "";

			// eve_fi2
			if (!ew_Empty($evento->eve_fi2->Upload->DbValue)) {
				$evento->eve_fi2->ViewValue = $evento->eve_fi2->Upload->DbValue;
				$evento->eve_fi2->ImageWidth = 120;
				$evento->eve_fi2->ImageHeight = 0;
				$evento->eve_fi2->ImageAlt = $evento->eve_fi2->FldAlt();
			} else {
				$evento->eve_fi2->ViewValue = "";
			}
			$evento->eve_fi2->CssStyle = "";
			$evento->eve_fi2->CssClass = "";
			$evento->eve_fi2->ViewCustomAttributes = "";

			// eve_fi3
			if (!ew_Empty($evento->eve_fi3->Upload->DbValue)) {
				$evento->eve_fi3->ViewValue = $evento->eve_fi3->Upload->DbValue;
				$evento->eve_fi3->ImageWidth = 120;
				$evento->eve_fi3->ImageHeight = 0;
				$evento->eve_fi3->ImageAlt = $evento->eve_fi3->FldAlt();
			} else {
				$evento->eve_fi3->ViewValue = "";
			}
			$evento->eve_fi3->CssStyle = "";
			$evento->eve_fi3->CssClass = "";
			$evento->eve_fi3->ViewCustomAttributes = "";

			// eve_dep_cod
			$evento->eve_dep_cod->HrefValue = "";
			$evento->eve_dep_cod->TooltipValue = "";

			// eve_prv_cod
			$evento->eve_prv_cod->HrefValue = "";
			$evento->eve_prv_cod->TooltipValue = "";

			// eve_mun_cod
			$evento->eve_mun_cod->HrefValue = "";
			$evento->eve_mun_cod->TooltipValue = "";

			// eve_com_cod
			$evento->eve_com_cod->HrefValue = "";
			$evento->eve_com_cod->TooltipValue = "";

			// eve_lug
			$evento->eve_lug->HrefValue = "";
			$evento->eve_lug->TooltipValue = "";

			// eve_nom
			$evento->eve_nom->HrefValue = "";
			$evento->eve_nom->TooltipValue = "";

			// eve_des
			$evento->eve_des->HrefValue = "";
			$evento->eve_des->TooltipValue = "";

			// eve_obj
			$evento->eve_obj->HrefValue = "";
			$evento->eve_obj->TooltipValue = "";

			// eve_res
			$evento->eve_res->HrefValue = "";
			$evento->eve_res->TooltipValue = "";

			// eve_dur
			$evento->eve_dur->HrefValue = "";
			$evento->eve_dur->TooltipValue = "";

			// eve_fei
			$evento->eve_fei->HrefValue = "";
			$evento->eve_fei->TooltipValue = "";

			// eve_fef
			$evento->eve_fef->HrefValue = "";
			$evento->eve_fef->TooltipValue = "";

			// eve_dis
			$evento->eve_dis->HrefValue = "";
			$evento->eve_dis->TooltipValue = "";

			// eve_com
			$evento->eve_com->HrefValue = "";
			$evento->eve_com->TooltipValue = "";

			// eve_hom
			$evento->eve_hom->HrefValue = "";
			$evento->eve_hom->TooltipValue = "";

			// eve_muj
			$evento->eve_muj->HrefValue = "";
			$evento->eve_muj->TooltipValue = "";

			// eve_for
			$evento->eve_for->HrefValue = "";
			$evento->eve_for->TooltipValue = "";

			// eve_dem
			$evento->eve_dem->HrefValue = "";
			$evento->eve_dem->TooltipValue = "";

			// eve_sta
			$evento->eve_sta->HrefValue = "";
			$evento->eve_sta->TooltipValue = "";

			// eve_lo1
			$evento->eve_lo1->HrefValue = "";
			$evento->eve_lo1->TooltipValue = "";

			// eve_tx1
			$evento->eve_tx1->HrefValue = "";
			$evento->eve_tx1->TooltipValue = "";

			// eve_tit
			$evento->eve_tit->HrefValue = "";
			$evento->eve_tit->TooltipValue = "";

			// eve_tx2
			$evento->eve_tx2->HrefValue = "";
			$evento->eve_tx2->TooltipValue = "";

			// eve_ftx
			$evento->eve_ftx->HrefValue = "";
			$evento->eve_ftx->TooltipValue = "";

			// eve_fi1_a
			$evento->eve_fi1_a->HrefValue = "";
			$evento->eve_fi1_a->TooltipValue = "";

			// eve_fi1_b
			$evento->eve_fi1_b->HrefValue = "";
			$evento->eve_fi1_b->TooltipValue = "";

			// eve_fi1_c
			$evento->eve_fi1_c->HrefValue = "";
			$evento->eve_fi1_c->TooltipValue = "";

			// eve_fi2_a
			$evento->eve_fi2_a->HrefValue = "";
			$evento->eve_fi2_a->TooltipValue = "";

			// eve_fi2_b
			$evento->eve_fi2_b->HrefValue = "";
			$evento->eve_fi2_b->TooltipValue = "";

			// eve_fi2_c
			$evento->eve_fi2_c->HrefValue = "";
			$evento->eve_fi2_c->TooltipValue = "";

			// eve_fi3_a
			$evento->eve_fi3_a->HrefValue = "";
			$evento->eve_fi3_a->TooltipValue = "";

			// eve_fi3_b
			$evento->eve_fi3_b->HrefValue = "";
			$evento->eve_fi3_b->TooltipValue = "";

			// eve_fi3_c
			$evento->eve_fi3_c->HrefValue = "";
			$evento->eve_fi3_c->TooltipValue = "";

			// eve_fi1
			$evento->eve_fi1->HrefValue = "";
			$evento->eve_fi1->TooltipValue = "";

			// eve_fi2
			$evento->eve_fi2->HrefValue = "";
			$evento->eve_fi2->TooltipValue = "";

			// eve_fi3
			$evento->eve_fi3->HrefValue = "";
			$evento->eve_fi3->TooltipValue = "";
		} elseif ($evento->RowType == EW_ROWTYPE_ADD) { // Add row

			// eve_dep_cod
			$evento->eve_dep_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `dep_cod`, `dep_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$evento->eve_dep_cod->EditValue = $arwrk;

			// eve_prv_cod
			$evento->eve_prv_cod->EditCustomAttributes = "";
			if (trim(strval($evento->eve_prv_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($evento->eve_prv_cod->CurrentValue) . "'";
			}
			$sSqlWrk = "SELECT `prv_cod`, `prv_nom`, '' AS Disp2Fld, `prv_dep_cod` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), ""));
			$evento->eve_prv_cod->EditValue = $arwrk;

			// eve_mun_cod
			$evento->eve_mun_cod->EditCustomAttributes = "";
			if (trim(strval($evento->eve_mun_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($evento->eve_mun_cod->CurrentValue) . "'";
			}
			$sSqlWrk = "SELECT `mun_cod`, `mun_nom`, '' AS Disp2Fld, `mun_prv_cod` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), ""));
			$evento->eve_mun_cod->EditValue = $arwrk;

			// eve_com_cod
			$evento->eve_com_cod->EditCustomAttributes = "";
			if (trim(strval($evento->eve_com_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`com_cod` = '" . ew_AdjustSql($evento->eve_com_cod->CurrentValue) . "'";
			}
			$sSqlWrk = "SELECT `com_cod`, `com_nom`, '' AS Disp2Fld, `com_mun_cod` FROM `comunidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), ""));
			$evento->eve_com_cod->EditValue = $arwrk;

			// eve_lug
			$evento->eve_lug->EditCustomAttributes = "";
			$evento->eve_lug->EditValue = ew_HtmlEncode($evento->eve_lug->CurrentValue);

			// eve_nom
			$evento->eve_nom->EditCustomAttributes = "";
			$evento->eve_nom->EditValue = ew_HtmlEncode($evento->eve_nom->CurrentValue);

			// eve_des
			$evento->eve_des->EditCustomAttributes = "";
			$evento->eve_des->EditValue = ew_HtmlEncode($evento->eve_des->CurrentValue);

			// eve_obj
			$evento->eve_obj->EditCustomAttributes = "";
			$evento->eve_obj->EditValue = ew_HtmlEncode($evento->eve_obj->CurrentValue);

			// eve_res
			$evento->eve_res->EditCustomAttributes = "";
			$evento->eve_res->EditValue = ew_HtmlEncode($evento->eve_res->CurrentValue);

			// eve_dur
			$evento->eve_dur->EditCustomAttributes = "";
			$evento->eve_dur->EditValue = ew_HtmlEncode($evento->eve_dur->CurrentValue);

			// eve_fei
			$evento->eve_fei->EditCustomAttributes = "";
			$evento->eve_fei->EditValue = ew_HtmlEncode(ew_FormatDateTime($evento->eve_fei->CurrentValue, 7));

			// eve_fef
			$evento->eve_fef->EditCustomAttributes = "";
			$evento->eve_fef->EditValue = ew_HtmlEncode(ew_FormatDateTime($evento->eve_fef->CurrentValue, 7));

			// eve_dis
			$evento->eve_dis->EditCustomAttributes = "";
			$evento->eve_dis->EditValue = ew_HtmlEncode($evento->eve_dis->CurrentValue);

			// eve_com
			$evento->eve_com->EditCustomAttributes = "";
			$evento->eve_com->EditValue = ew_HtmlEncode($evento->eve_com->CurrentValue);

			// eve_hom
			$evento->eve_hom->EditCustomAttributes = "";
			$evento->eve_hom->EditValue = ew_HtmlEncode($evento->eve_hom->CurrentValue);

			// eve_muj
			$evento->eve_muj->EditCustomAttributes = "";
			$evento->eve_muj->EditValue = ew_HtmlEncode($evento->eve_muj->CurrentValue);

			// eve_for
			$evento->eve_for->EditCustomAttributes = "";
			$evento->eve_for->EditValue = ew_HtmlEncode($evento->eve_for->CurrentValue);

			// eve_dem
			$evento->eve_dem->EditCustomAttributes = "";
			$evento->eve_dem->EditValue = ew_HtmlEncode($evento->eve_dem->CurrentValue);

			// eve_sta
			$evento->eve_sta->EditCustomAttributes = "";
			$arwrk = array();
			$arwrk[] = array("0", "Vigente");
			$arwrk[] = array("1", "Receso");
			$arwrk[] = array("2", "Cancelado");
			$arwrk[] = array("3", "Completado");
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$evento->eve_sta->EditValue = $arwrk;

			// eve_lo1
			$evento->eve_lo1->EditCustomAttributes = "";
			if (!ew_Empty($evento->eve_lo1->Upload->DbValue)) {
				$evento->eve_lo1->EditValue = $evento->eve_lo1->Upload->DbValue;
				$evento->eve_lo1->ImageWidth = 120;
				$evento->eve_lo1->ImageHeight = 0;
				$evento->eve_lo1->ImageAlt = $evento->eve_lo1->FldAlt();
			} else {
				$evento->eve_lo1->EditValue = "";
			}

			// eve_tx1
			$evento->eve_tx1->EditCustomAttributes = "";
			$evento->eve_tx1->EditValue = ew_HtmlEncode($evento->eve_tx1->CurrentValue);

			// eve_tit
			$evento->eve_tit->EditCustomAttributes = "";
			$evento->eve_tit->EditValue = ew_HtmlEncode($evento->eve_tit->CurrentValue);

			// eve_tx2
			$evento->eve_tx2->EditCustomAttributes = "";
			$evento->eve_tx2->EditValue = ew_HtmlEncode($evento->eve_tx2->CurrentValue);

			// eve_ftx
			$evento->eve_ftx->EditCustomAttributes = "";
			$evento->eve_ftx->EditValue = ew_HtmlEncode($evento->eve_ftx->CurrentValue);

			// eve_fi1_a
			$evento->eve_fi1_a->EditCustomAttributes = "";
			$evento->eve_fi1_a->EditValue = ew_HtmlEncode($evento->eve_fi1_a->CurrentValue);

			// eve_fi1_b
			$evento->eve_fi1_b->EditCustomAttributes = "";
			$evento->eve_fi1_b->EditValue = ew_HtmlEncode($evento->eve_fi1_b->CurrentValue);

			// eve_fi1_c
			$evento->eve_fi1_c->EditCustomAttributes = "";
			$evento->eve_fi1_c->EditValue = ew_HtmlEncode($evento->eve_fi1_c->CurrentValue);

			// eve_fi2_a
			$evento->eve_fi2_a->EditCustomAttributes = "";
			$evento->eve_fi2_a->EditValue = ew_HtmlEncode($evento->eve_fi2_a->CurrentValue);

			// eve_fi2_b
			$evento->eve_fi2_b->EditCustomAttributes = "";
			$evento->eve_fi2_b->EditValue = ew_HtmlEncode($evento->eve_fi2_b->CurrentValue);

			// eve_fi2_c
			$evento->eve_fi2_c->EditCustomAttributes = "";
			$evento->eve_fi2_c->EditValue = ew_HtmlEncode($evento->eve_fi2_c->CurrentValue);

			// eve_fi3_a
			$evento->eve_fi3_a->EditCustomAttributes = "";
			$evento->eve_fi3_a->EditValue = ew_HtmlEncode($evento->eve_fi3_a->CurrentValue);

			// eve_fi3_b
			$evento->eve_fi3_b->EditCustomAttributes = "";
			$evento->eve_fi3_b->EditValue = ew_HtmlEncode($evento->eve_fi3_b->CurrentValue);

			// eve_fi3_c
			$evento->eve_fi3_c->EditCustomAttributes = "";
			$evento->eve_fi3_c->EditValue = ew_HtmlEncode($evento->eve_fi3_c->CurrentValue);

			// eve_fi1
			$evento->eve_fi1->EditCustomAttributes = "";
			if (!ew_Empty($evento->eve_fi1->Upload->DbValue)) {
				$evento->eve_fi1->EditValue = $evento->eve_fi1->Upload->DbValue;
				$evento->eve_fi1->ImageWidth = 120;
				$evento->eve_fi1->ImageHeight = 0;
				$evento->eve_fi1->ImageAlt = $evento->eve_fi1->FldAlt();
			} else {
				$evento->eve_fi1->EditValue = "";
			}

			// eve_fi2
			$evento->eve_fi2->EditCustomAttributes = "";
			if (!ew_Empty($evento->eve_fi2->Upload->DbValue)) {
				$evento->eve_fi2->EditValue = $evento->eve_fi2->Upload->DbValue;
				$evento->eve_fi2->ImageWidth = 120;
				$evento->eve_fi2->ImageHeight = 0;
				$evento->eve_fi2->ImageAlt = $evento->eve_fi2->FldAlt();
			} else {
				$evento->eve_fi2->EditValue = "";
			}

			// eve_fi3
			$evento->eve_fi3->EditCustomAttributes = "";
			if (!ew_Empty($evento->eve_fi3->Upload->DbValue)) {
				$evento->eve_fi3->EditValue = $evento->eve_fi3->Upload->DbValue;
				$evento->eve_fi3->ImageWidth = 120;
				$evento->eve_fi3->ImageHeight = 0;
				$evento->eve_fi3->ImageAlt = $evento->eve_fi3->FldAlt();
			} else {
				$evento->eve_fi3->EditValue = "";
			}
		}

		// Call Row Rendered event
		if ($evento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$evento->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $evento;

		// Initialize form error message
		$gsFormError = "";
		if (!ew_CheckFileType($evento->eve_lo1->Upload->FileName)) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("WrongFileType");
		}
		if ($evento->eve_lo1->Upload->FileSize > 0 && EW_MAX_FILE_SIZE > 0 && $evento->eve_lo1->Upload->FileSize > EW_MAX_FILE_SIZE) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= str_replace("%s", EW_MAX_FILE_SIZE, $Language->Phrase("MaxFileSize"));
		}
		if (in_array($evento->eve_lo1->Upload->Error, array(1, 2, 3, 6, 7, 8))) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("PhpUploadErr" . $evento->eve_lo1->Upload->Error);
		}
		if (!ew_CheckFileType($evento->eve_fi1->Upload->FileName)) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("WrongFileType");
		}
		if ($evento->eve_fi1->Upload->FileSize > 0 && EW_MAX_FILE_SIZE > 0 && $evento->eve_fi1->Upload->FileSize > EW_MAX_FILE_SIZE) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= str_replace("%s", EW_MAX_FILE_SIZE, $Language->Phrase("MaxFileSize"));
		}
		if (in_array($evento->eve_fi1->Upload->Error, array(1, 2, 3, 6, 7, 8))) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("PhpUploadErr" . $evento->eve_fi1->Upload->Error);
		}
		if (!ew_CheckFileType($evento->eve_fi2->Upload->FileName)) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("WrongFileType");
		}
		if ($evento->eve_fi2->Upload->FileSize > 0 && EW_MAX_FILE_SIZE > 0 && $evento->eve_fi2->Upload->FileSize > EW_MAX_FILE_SIZE) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= str_replace("%s", EW_MAX_FILE_SIZE, $Language->Phrase("MaxFileSize"));
		}
		if (in_array($evento->eve_fi2->Upload->Error, array(1, 2, 3, 6, 7, 8))) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("PhpUploadErr" . $evento->eve_fi2->Upload->Error);
		}
		if (!ew_CheckFileType($evento->eve_fi3->Upload->FileName)) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("WrongFileType");
		}
		if ($evento->eve_fi3->Upload->FileSize > 0 && EW_MAX_FILE_SIZE > 0 && $evento->eve_fi3->Upload->FileSize > EW_MAX_FILE_SIZE) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= str_replace("%s", EW_MAX_FILE_SIZE, $Language->Phrase("MaxFileSize"));
		}
		if (in_array($evento->eve_fi3->Upload->Error, array(1, 2, 3, 6, 7, 8))) {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("PhpUploadErr" . $evento->eve_fi3->Upload->Error);
		}

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($evento->eve_dep_cod->FormValue) && $evento->eve_dep_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_dep_cod->FldCaption();
		}
		if (!is_null($evento->eve_prv_cod->FormValue) && $evento->eve_prv_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_prv_cod->FldCaption();
		}
		if (!is_null($evento->eve_mun_cod->FormValue) && $evento->eve_mun_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_mun_cod->FldCaption();
		}
		if (!is_null($evento->eve_lug->FormValue) && $evento->eve_lug->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_lug->FldCaption();
		}
		if (!is_null($evento->eve_nom->FormValue) && $evento->eve_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_nom->FldCaption();
		}
		if (!is_null($evento->eve_des->FormValue) && $evento->eve_des->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_des->FldCaption();
		}
		if (!is_null($evento->eve_obj->FormValue) && $evento->eve_obj->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_obj->FldCaption();
		}
		if (!ew_CheckNumber($evento->eve_dur->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $evento->eve_dur->FldErrMsg();
		}
		if (!is_null($evento->eve_fei->FormValue) && $evento->eve_fei->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_fei->FldCaption();
		}
		if (!ew_CheckEuroDate($evento->eve_fei->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $evento->eve_fei->FldErrMsg();
		}
		if (!ew_CheckEuroDate($evento->eve_fef->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $evento->eve_fef->FldErrMsg();
		}
		if (!is_null($evento->eve_dis->FormValue) && $evento->eve_dis->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento->eve_dis->FldCaption();
		}
		if (!ew_CheckInteger($evento->eve_hom->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $evento->eve_hom->FldErrMsg();
		}
		if (!ew_CheckInteger($evento->eve_muj->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $evento->eve_muj->FldErrMsg();
		}
		if (!ew_CheckInteger($evento->eve_dem->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $evento->eve_dem->FldErrMsg();
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $sFormCustomError;
		}
		return $ValidateForm;
	}

	// Add record
	function AddRow() {
		global $conn, $Language, $Security, $evento;
		$rsnew = array();

		// eve_dep_cod
		$evento->eve_dep_cod->SetDbValueDef($rsnew, $evento->eve_dep_cod->CurrentValue, 0, FALSE);

		// eve_prv_cod
		$evento->eve_prv_cod->SetDbValueDef($rsnew, $evento->eve_prv_cod->CurrentValue, "", FALSE);

		// eve_mun_cod
		$evento->eve_mun_cod->SetDbValueDef($rsnew, $evento->eve_mun_cod->CurrentValue, "", FALSE);

		// eve_com_cod
		$evento->eve_com_cod->SetDbValueDef($rsnew, $evento->eve_com_cod->CurrentValue, NULL, FALSE);

		// eve_lug
		$evento->eve_lug->SetDbValueDef($rsnew, $evento->eve_lug->CurrentValue, "", FALSE);

		// eve_nom
		$evento->eve_nom->SetDbValueDef($rsnew, $evento->eve_nom->CurrentValue, "", FALSE);

		// eve_des
		$evento->eve_des->SetDbValueDef($rsnew, $evento->eve_des->CurrentValue, "", FALSE);

		// eve_obj
		$evento->eve_obj->SetDbValueDef($rsnew, $evento->eve_obj->CurrentValue, "", FALSE);

		// eve_res
		$evento->eve_res->SetDbValueDef($rsnew, $evento->eve_res->CurrentValue, NULL, FALSE);

		// eve_dur
		$evento->eve_dur->SetDbValueDef($rsnew, $evento->eve_dur->CurrentValue, NULL, TRUE);

		// eve_fei
		$evento->eve_fei->SetDbValueDef($rsnew, ew_UnFormatDateTime($evento->eve_fei->CurrentValue, 7, FALSE), NULL);

		// eve_fef
		$evento->eve_fef->SetDbValueDef($rsnew, ew_UnFormatDateTime($evento->eve_fef->CurrentValue, 7, FALSE), NULL);

		// eve_dis
		$evento->eve_dis->SetDbValueDef($rsnew, $evento->eve_dis->CurrentValue, "", FALSE);

		// eve_com
		$evento->eve_com->SetDbValueDef($rsnew, $evento->eve_com->CurrentValue, NULL, FALSE);

		// eve_hom
		$evento->eve_hom->SetDbValueDef($rsnew, $evento->eve_hom->CurrentValue, 0, TRUE);

		// eve_muj
		$evento->eve_muj->SetDbValueDef($rsnew, $evento->eve_muj->CurrentValue, 0, TRUE);

		// eve_for
		$evento->eve_for->SetDbValueDef($rsnew, $evento->eve_for->CurrentValue, NULL, FALSE);

		// eve_dem
		$evento->eve_dem->SetDbValueDef($rsnew, $evento->eve_dem->CurrentValue, NULL, TRUE);

		// eve_sta
		$evento->eve_sta->SetDbValueDef($rsnew, $evento->eve_sta->CurrentValue, 0, TRUE);

		// eve_lo1
		$evento->eve_lo1->Upload->SaveToSession(); // Save file value to Session
		if (is_null($evento->eve_lo1->Upload->Value)) {
			$rsnew['eve_lo1'] = NULL;
		} else {
			$rsnew['eve_lo1'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_lo1->UploadPath), $evento->eve_lo1->Upload->FileName);
		}
		$evento->eve_lo1->ImageWidth = 120; // Resize width
		$evento->eve_lo1->ImageHeight = 0; // Resize height

		// eve_tx1
		$evento->eve_tx1->SetDbValueDef($rsnew, $evento->eve_tx1->CurrentValue, NULL, FALSE);

		// eve_tit
		$evento->eve_tit->SetDbValueDef($rsnew, $evento->eve_tit->CurrentValue, NULL, FALSE);

		// eve_tx2
		$evento->eve_tx2->SetDbValueDef($rsnew, $evento->eve_tx2->CurrentValue, NULL, FALSE);

		// eve_ftx
		$evento->eve_ftx->SetDbValueDef($rsnew, $evento->eve_ftx->CurrentValue, NULL, FALSE);

		// eve_fi1_a
		$evento->eve_fi1_a->SetDbValueDef($rsnew, $evento->eve_fi1_a->CurrentValue, NULL, FALSE);

		// eve_fi1_b
		$evento->eve_fi1_b->SetDbValueDef($rsnew, $evento->eve_fi1_b->CurrentValue, NULL, FALSE);

		// eve_fi1_c
		$evento->eve_fi1_c->SetDbValueDef($rsnew, $evento->eve_fi1_c->CurrentValue, NULL, FALSE);

		// eve_fi2_a
		$evento->eve_fi2_a->SetDbValueDef($rsnew, $evento->eve_fi2_a->CurrentValue, NULL, FALSE);

		// eve_fi2_b
		$evento->eve_fi2_b->SetDbValueDef($rsnew, $evento->eve_fi2_b->CurrentValue, NULL, FALSE);

		// eve_fi2_c
		$evento->eve_fi2_c->SetDbValueDef($rsnew, $evento->eve_fi2_c->CurrentValue, NULL, FALSE);

		// eve_fi3_a
		$evento->eve_fi3_a->SetDbValueDef($rsnew, $evento->eve_fi3_a->CurrentValue, NULL, FALSE);

		// eve_fi3_b
		$evento->eve_fi3_b->SetDbValueDef($rsnew, $evento->eve_fi3_b->CurrentValue, NULL, FALSE);

		// eve_fi3_c
		$evento->eve_fi3_c->SetDbValueDef($rsnew, $evento->eve_fi3_c->CurrentValue, NULL, FALSE);

		// eve_fi1
		$evento->eve_fi1->Upload->SaveToSession(); // Save file value to Session
		if (is_null($evento->eve_fi1->Upload->Value)) {
			$rsnew['eve_fi1'] = NULL;
		} else {
			$rsnew['eve_fi1'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_fi1->UploadPath), $evento->eve_fi1->Upload->FileName);
		}
		$evento->eve_fi1->ImageWidth = 120; // Resize width
		$evento->eve_fi1->ImageHeight = 0; // Resize height

		// eve_fi2
		$evento->eve_fi2->Upload->SaveToSession(); // Save file value to Session
		if (is_null($evento->eve_fi2->Upload->Value)) {
			$rsnew['eve_fi2'] = NULL;
		} else {
			$rsnew['eve_fi2'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_fi2->UploadPath), $evento->eve_fi2->Upload->FileName);
		}
		$evento->eve_fi2->ImageWidth = 120; // Resize width
		$evento->eve_fi2->ImageHeight = 0; // Resize height

		// eve_fi3
		$evento->eve_fi3->Upload->SaveToSession(); // Save file value to Session
		if (is_null($evento->eve_fi3->Upload->Value)) {
			$rsnew['eve_fi3'] = NULL;
		} else {
			$rsnew['eve_fi3'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_fi3->UploadPath), $evento->eve_fi3->Upload->FileName);
		}
		$evento->eve_fi3->ImageWidth = 120; // Resize width
		$evento->eve_fi3->ImageHeight = 0; // Resize height

		// Call Row Inserting event
		$bInsertRow = $evento->Row_Inserting($rsnew);
		if ($bInsertRow) {
			if (!ew_Empty($evento->eve_lo1->Upload->Value)) {
				$evento->eve_lo1->Upload->RestoreFromSession(); // Restore original value
				$evento->eve_lo1->Upload->Resize($evento->eve_lo1->ImageWidth, $evento->eve_lo1->ImageHeight, 75);
			}
			$evento->eve_lo1->ImageWidth = 0; // Reset image width
			$evento->eve_lo1->ImageHeight = 0; // Reset image height
			if (!ew_Empty($evento->eve_lo1->Upload->Value)) {
				$evento->eve_lo1->Upload->SaveToFile($evento->eve_lo1->UploadPath, $rsnew['eve_lo1'], FALSE);
			}
			if (!ew_Empty($evento->eve_fi1->Upload->Value)) {
				$evento->eve_fi1->Upload->RestoreFromSession(); // Restore original value
				$evento->eve_fi1->Upload->Resize($evento->eve_fi1->ImageWidth, $evento->eve_fi1->ImageHeight, 75);
			}
			$evento->eve_fi1->ImageWidth = 0; // Reset image width
			$evento->eve_fi1->ImageHeight = 0; // Reset image height
			if (!ew_Empty($evento->eve_fi1->Upload->Value)) {
				$evento->eve_fi1->Upload->SaveToFile($evento->eve_fi1->UploadPath, $rsnew['eve_fi1'], FALSE);
			}
			if (!ew_Empty($evento->eve_fi2->Upload->Value)) {
				$evento->eve_fi2->Upload->RestoreFromSession(); // Restore original value
				$evento->eve_fi2->Upload->Resize($evento->eve_fi2->ImageWidth, $evento->eve_fi2->ImageHeight, 75);
			}
			$evento->eve_fi2->ImageWidth = 0; // Reset image width
			$evento->eve_fi2->ImageHeight = 0; // Reset image height
			if (!ew_Empty($evento->eve_fi2->Upload->Value)) {
				$evento->eve_fi2->Upload->SaveToFile($evento->eve_fi2->UploadPath, $rsnew['eve_fi2'], FALSE);
			}
			if (!ew_Empty($evento->eve_fi3->Upload->Value)) {
				$evento->eve_fi3->Upload->RestoreFromSession(); // Restore original value
				$evento->eve_fi3->Upload->Resize($evento->eve_fi3->ImageWidth, $evento->eve_fi3->ImageHeight, 75);
			}
			$evento->eve_fi3->ImageWidth = 0; // Reset image width
			$evento->eve_fi3->ImageHeight = 0; // Reset image height
			if (!ew_Empty($evento->eve_fi3->Upload->Value)) {
				$evento->eve_fi3->Upload->SaveToFile($evento->eve_fi3->UploadPath, $rsnew['eve_fi3'], FALSE);
			}
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($evento->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($evento->CancelMessage <> "") {
				$this->setMessage($evento->CancelMessage);
				$evento->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {
			$evento->eve_cod->setDbValue($conn->Insert_ID());
			$rsnew['eve_cod'] = $evento->eve_cod->DbValue;

			// Call Row Inserted event
			$evento->Row_Inserted($rsnew);
		}

		// eve_lo1
		$evento->eve_lo1->Upload->RemoveFromSession(); // Remove file value from Session

		// eve_fi1
		$evento->eve_fi1->Upload->RemoveFromSession(); // Remove file value from Session

		// eve_fi2
		$evento->eve_fi2->Upload->RemoveFromSession(); // Remove file value from Session

		// eve_fi3
		$evento->eve_fi3->Upload->RemoveFromSession(); // Remove file value from Session
		return $AddRow;
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
