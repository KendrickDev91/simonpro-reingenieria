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
$evento_search = new cevento_search();
$Page =& $evento_search;

// Page init
$evento_search->Page_Init();

// Page main
$evento_search->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var evento_search = new ew_Page("evento_search");

// page properties
evento_search.PageID = "search"; // page ID
evento_search.FormID = "feventosearch"; // form ID
var EW_PAGE_ID = evento_search.PageID; // for backward compatibility

// extend page with validate function for search
evento_search.ValidateSearch = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (this.ValidateRequired) {
		var infix = "";
		elm = fobj.elements["x" + infix + "_eve_fei"];
		if (elm && !ew_CheckEuroDate(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_fei->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_fef"];
		if (elm && !ew_CheckEuroDate(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_fef->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_hom"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_hom->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_eve_dem"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($evento->eve_dem->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj))
			return false;
	}
	for (var i=0; i<fobj.elements.length; i++) {
		var elem = fobj.elements[i];
		if (elem.name.substring(0,2) == "s_" || elem.name.substring(0,3) == "sv_")
			elem.value = "";
	}
	return true;
}

// extend page with Form_CustomValidate function
evento_search.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_search.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_search.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Search") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento->TableCaption() ?><br><br>
<a href="<?php echo $evento->getReturnUrl() ?>"><?php echo $Language->Phrase("BackToList") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_search->ShowMessage();
?>
<form name="feventosearch" id="feventosearch" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return evento_search.ValidateSearch(this);">
<p>
<input type="hidden" name="t" id="t" value="evento">
<input type="hidden" name="a_search" id="a_search" value="S">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
	<tr<?php echo $evento->eve_lug->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_lug->FldCaption() ?></td>
		<td<?php echo $evento->eve_lug->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_lug" id="z_eve_lug" value="LIKE"></span></td>
		<td<?php echo $evento->eve_lug->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_lug" id="x_eve_lug" title="<?php echo $evento->eve_lug->FldTitle() ?>" size="30" maxlength="150" value="<?php echo $evento->eve_lug->EditValue ?>"<?php echo $evento->eve_lug->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_nom->FldCaption() ?></td>
		<td<?php echo $evento->eve_nom->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_nom" id="z_eve_nom" value="LIKE"></span></td>
		<td<?php echo $evento->eve_nom->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_nom" id="x_eve_nom" title="<?php echo $evento->eve_nom->FldTitle() ?>" size="30" maxlength="255" value="<?php echo $evento->eve_nom->EditValue ?>"<?php echo $evento->eve_nom->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_des->FldCaption() ?></td>
		<td<?php echo $evento->eve_des->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_des" id="z_eve_des" value="LIKE"></span></td>
		<td<?php echo $evento->eve_des->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_des" id="x_eve_des" title="<?php echo $evento->eve_des->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_des->EditAttributes() ?>><?php echo $evento->eve_des->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_obj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_obj->FldCaption() ?></td>
		<td<?php echo $evento->eve_obj->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_obj" id="z_eve_obj" value="LIKE"></span></td>
		<td<?php echo $evento->eve_obj->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_obj" id="x_eve_obj" title="<?php echo $evento->eve_obj->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_obj->EditAttributes() ?>><?php echo $evento->eve_obj->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_res->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_res->FldCaption() ?></td>
		<td<?php echo $evento->eve_res->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_res" id="z_eve_res" value="LIKE"></span></td>
		<td<?php echo $evento->eve_res->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_res" id="x_eve_res" title="<?php echo $evento->eve_res->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_res->EditAttributes() ?>><?php echo $evento->eve_res->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fei->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fei->FldCaption() ?></td>
		<td<?php echo $evento->eve_fei->CellAttributes() ?>><span class="ewSearchOpr"><select name="z_eve_fei" id="z_eve_fei" onchange="ew_SrchOprChanged('z_eve_fei')"><option value="="<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator=="=") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("=") ?></option><option value="<>"<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator=="<>") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("<>") ?></option><option value="<"<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator=="<") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("<") ?></option><option value="<="<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator=="<=") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("<=") ?></option><option value=">"<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator==">") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase(">") ?></option><option value=">="<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator==">=") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase(">=") ?></option><option value="BETWEEN"<?php echo ($evento->eve_fei->AdvancedSearch->SearchOperator=="BETWEEN") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("BETWEEN") ?></option></select></span></td>
		<td<?php echo $evento->eve_fei->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fei" id="x_eve_fei" title="<?php echo $evento->eve_fei->FldTitle() ?>" value="<?php echo $evento->eve_fei->EditValue ?>"<?php echo $evento->eve_fei->EditAttributes() ?>>
&nbsp;<img src="images/calendar.png" id="cal_x_eve_fei" name="cal_x_eve_fei" alt="<?php echo $Language->Phrase("PickDate") ?>" title="<?php echo $Language->Phrase("PickDate") ?>" style="cursor:pointer;cursor:hand;">
<script type="text/javascript">
Calendar.setup({
	inputField: "x_eve_fei", // input field id
	ifFormat: "%d/%m/%Y", // date format
	button: "cal_x_eve_fei" // button id
});
</script>
</span>
				<span class="ewSearchOpr" style="display: none" id="btw1_eve_fei" name="btw1_eve_fei">&nbsp;<?php echo $Language->Phrase("AND") ?>&nbsp;</span>
				<span class="phpmaker" style="float: left;" style="display: none" id="btw1_eve_fei" name="btw1_eve_fei">
<input type="text" name="y_eve_fei" id="y_eve_fei" title="<?php echo $evento->eve_fei->FldTitle() ?>" value="<?php echo $evento->eve_fei->EditValue2 ?>"<?php echo $evento->eve_fei->EditAttributes() ?>>
&nbsp;<img src="images/calendar.png" id="cal_y_eve_fei" name="cal_y_eve_fei" alt="<?php echo $Language->Phrase("PickDate") ?>" title="<?php echo $Language->Phrase("PickDate") ?>" style="cursor:pointer;cursor:hand;">
<script type="text/javascript">
Calendar.setup({
	inputField: "y_eve_fei", // input field id
	ifFormat: "%d/%m/%Y", // date format
	button: "cal_y_eve_fei" // button id
});
</script>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fef->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fef->FldCaption() ?></td>
		<td<?php echo $evento->eve_fef->CellAttributes() ?>><span class="ewSearchOpr"><select name="z_eve_fef" id="z_eve_fef" onchange="ew_SrchOprChanged('z_eve_fef')"><option value="="<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator=="=") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("=") ?></option><option value="<>"<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator=="<>") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("<>") ?></option><option value="<"<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator=="<") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("<") ?></option><option value="<="<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator=="<=") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("<=") ?></option><option value=">"<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator==">") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase(">") ?></option><option value=">="<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator==">=") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase(">=") ?></option><option value="BETWEEN"<?php echo ($evento->eve_fef->AdvancedSearch->SearchOperator=="BETWEEN") ? " selected=\"selected\"" : "" ?> ><?php echo $Language->Phrase("BETWEEN") ?></option></select></span></td>
		<td<?php echo $evento->eve_fef->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fef" id="x_eve_fef" title="<?php echo $evento->eve_fef->FldTitle() ?>" value="<?php echo $evento->eve_fef->EditValue ?>"<?php echo $evento->eve_fef->EditAttributes() ?>>
</span>
				<span class="ewSearchOpr" style="display: none" id="btw1_eve_fef" name="btw1_eve_fef">&nbsp;<?php echo $Language->Phrase("AND") ?>&nbsp;</span>
				<span class="phpmaker" style="float: left;" style="display: none" id="btw1_eve_fef" name="btw1_eve_fef">
<input type="text" name="y_eve_fef" id="y_eve_fef" title="<?php echo $evento->eve_fef->FldTitle() ?>" value="<?php echo $evento->eve_fef->EditValue2 ?>"<?php echo $evento->eve_fef->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_dis->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dis->FldCaption() ?></td>
		<td<?php echo $evento->eve_dis->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_dis" id="z_eve_dis" value="LIKE"></span></td>
		<td<?php echo $evento->eve_dis->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_dis" id="x_eve_dis" title="<?php echo $evento->eve_dis->FldTitle() ?>" cols="0" rows="0"<?php echo $evento->eve_dis->EditAttributes() ?>><?php echo $evento->eve_dis->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_com->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_com->FldCaption() ?></td>
		<td<?php echo $evento->eve_com->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_com" id="z_eve_com" value="LIKE"></span></td>
		<td<?php echo $evento->eve_com->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_com" id="x_eve_com" title="<?php echo $evento->eve_com->FldTitle() ?>" cols="35" rows="4"<?php echo $evento->eve_com->EditAttributes() ?>><?php echo $evento->eve_com->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_hom->FldCaption() ?></td>
		<td<?php echo $evento->eve_hom->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_eve_hom" id="z_eve_hom" value="="></span></td>
		<td<?php echo $evento->eve_hom->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_hom" id="x_eve_hom" title="<?php echo $evento->eve_hom->FldTitle() ?>" size="30" value="<?php echo $evento->eve_hom->EditValue ?>"<?php echo $evento->eve_hom->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_dem->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dem->FldCaption() ?></td>
		<td<?php echo $evento->eve_dem->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_eve_dem" id="z_eve_dem" value="="></span></td>
		<td<?php echo $evento->eve_dem->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_dem" id="x_eve_dem" title="<?php echo $evento->eve_dem->FldTitle() ?>" size="30" value="<?php echo $evento->eve_dem->EditValue ?>"<?php echo $evento->eve_dem->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_sta->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_sta->FldCaption() ?></td>
		<td<?php echo $evento->eve_sta->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_eve_sta" id="z_eve_sta" value="="></span></td>
		<td<?php echo $evento->eve_sta->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<select id="x_eve_sta" name="x_eve_sta" title="<?php echo $evento->eve_sta->FldTitle() ?>"<?php echo $evento->eve_sta->EditAttributes() ?>>
<?php
if (is_array($evento->eve_sta->EditValue)) {
	$arwrk = $evento->eve_sta->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($evento->eve_sta->AdvancedSearch->SearchValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_tx1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tx1->FldCaption() ?></td>
		<td<?php echo $evento->eve_tx1->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_tx1" id="z_eve_tx1" value="LIKE"></span></td>
		<td<?php echo $evento->eve_tx1->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_tx1" id="x_eve_tx1" title="<?php echo $evento->eve_tx1->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_tx1->EditAttributes() ?>><?php echo $evento->eve_tx1->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_tit->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tit->FldCaption() ?></td>
		<td<?php echo $evento->eve_tit->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_tit" id="z_eve_tit" value="LIKE"></span></td>
		<td<?php echo $evento->eve_tit->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_tit" id="x_eve_tit" title="<?php echo $evento->eve_tit->FldTitle() ?>" size="30" maxlength="255" value="<?php echo $evento->eve_tit->EditValue ?>"<?php echo $evento->eve_tit->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_tx2->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tx2->FldCaption() ?></td>
		<td<?php echo $evento->eve_tx2->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_tx2" id="z_eve_tx2" value="LIKE"></span></td>
		<td<?php echo $evento->eve_tx2->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<textarea name="x_eve_tx2" id="x_eve_tx2" title="<?php echo $evento->eve_tx2->FldTitle() ?>" cols="55" rows="0"<?php echo $evento->eve_tx2->EditAttributes() ?>><?php echo $evento->eve_tx2->EditValue ?></textarea>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_ftx->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_ftx->FldCaption() ?></td>
		<td<?php echo $evento->eve_ftx->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_ftx" id="z_eve_ftx" value="LIKE"></span></td>
		<td<?php echo $evento->eve_ftx->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_ftx" id="x_eve_ftx" title="<?php echo $evento->eve_ftx->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_ftx->EditValue ?>"<?php echo $evento->eve_ftx->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi1_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_a->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi1_a" id="z_eve_fi1_a" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi1_a->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi1_a" id="x_eve_fi1_a" title="<?php echo $evento->eve_fi1_a->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi1_a->EditValue ?>"<?php echo $evento->eve_fi1_a->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi1_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_b->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi1_b" id="z_eve_fi1_b" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi1_b->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi1_b" id="x_eve_fi1_b" title="<?php echo $evento->eve_fi1_b->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi1_b->EditValue ?>"<?php echo $evento->eve_fi1_b->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi1_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_c->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi1_c" id="z_eve_fi1_c" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi1_c->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi1_c" id="x_eve_fi1_c" title="<?php echo $evento->eve_fi1_c->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi1_c->EditValue ?>"<?php echo $evento->eve_fi1_c->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi2_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_a->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi2_a" id="z_eve_fi2_a" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi2_a->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi2_a" id="x_eve_fi2_a" title="<?php echo $evento->eve_fi2_a->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi2_a->EditValue ?>"<?php echo $evento->eve_fi2_a->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi2_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_b->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi2_b" id="z_eve_fi2_b" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi2_b->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi2_b" id="x_eve_fi2_b" title="<?php echo $evento->eve_fi2_b->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi2_b->EditValue ?>"<?php echo $evento->eve_fi2_b->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi2_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_c->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi2_c" id="z_eve_fi2_c" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi2_c->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi2_c" id="x_eve_fi2_c" title="<?php echo $evento->eve_fi2_c->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi2_c->EditValue ?>"<?php echo $evento->eve_fi2_c->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi3_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_a->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi3_a" id="z_eve_fi3_a" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi3_a->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi3_a" id="x_eve_fi3_a" title="<?php echo $evento->eve_fi3_a->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi3_a->EditValue ?>"<?php echo $evento->eve_fi3_a->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi3_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_b->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi3_b" id="z_eve_fi3_b" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi3_b->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi3_b" id="x_eve_fi3_b" title="<?php echo $evento->eve_fi3_b->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi3_b->EditValue ?>"<?php echo $evento->eve_fi3_b->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
	<tr<?php echo $evento->eve_fi3_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_c->CellAttributes() ?>><span class="ewSearchOpr"><?php echo $Language->Phrase("LIKE") ?><input type="hidden" name="z_eve_fi3_c" id="z_eve_fi3_c" value="LIKE"></span></td>
		<td<?php echo $evento->eve_fi3_c->CellAttributes() ?>>
			<div style="white-space: nowrap;">
				<span class="phpmaker" style="float: left;">
<input type="text" name="x_eve_fi3_c" id="x_eve_fi3_c" title="<?php echo $evento->eve_fi3_c->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $evento->eve_fi3_c->EditValue ?>"<?php echo $evento->eve_fi3_c->EditAttributes() ?>>
</span>
			</div>
		</td>
	</tr>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("Search")) ?>">
<input type="button" name="Reset" id="Reset" value="<?php echo ew_BtnCaption($Language->Phrase("Reset")) ?>" onclick="ew_ClearForm(this.form);">
</form>
<script language="JavaScript" type="text/javascript">
<!--
ew_SrchOprChanged('z_eve_fei');
ew_SrchOprChanged('z_eve_fef');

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
$evento_search->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_search {

	// Page ID
	var $PageID = 'search';

	// Table name
	var $TableName = 'evento';

	// Page object name
	var $PageObjName = 'evento_search';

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
	function cevento_search() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento)
		$GLOBALS["evento"] = new cevento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'search', TRUE);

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

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsSearchError, $evento;
		if ($this->IsPageRequest()) { // Validate request

			// Get action
			$evento->CurrentAction = $objForm->GetValue("a_search");
			switch ($evento->CurrentAction) {
				case "S": // Get search criteria

					// Build search string for advanced search, remove blank field
					$this->LoadSearchValues(); // Get search values
					if ($this->ValidateSearch()) {
						$sSrchStr = $this->BuildAdvancedSearch();
					} else {
						$sSrchStr = "";
						$this->setMessage($gsSearchError);
					}
					if ($sSrchStr <> "") {
						$sSrchStr = $evento->UrlParm($sSrchStr);
						$this->Page_Terminate("eventolist.php" . "?" . $sSrchStr); // Go to list page
					}
			}
		}

		// Restore search settings from Session
		if ($gsSearchError == "")
			$this->LoadAdvancedSearch();

		// Render row for search
		$evento->RowType = EW_ROWTYPE_SEARCH;
		$this->RenderRow();
	}

// Build advanced search
function BuildAdvancedSearch() {
	global $evento;
	$sSrchUrl = "";
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_lug); // eve_lug
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_nom); // eve_nom
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_des); // eve_des
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_obj); // eve_obj
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_res); // eve_res
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fei); // eve_fei
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fef); // eve_fef
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_dis); // eve_dis
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_com); // eve_com
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_hom); // eve_hom
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_dem); // eve_dem
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_sta); // eve_sta
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_tx1); // eve_tx1
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_tit); // eve_tit
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_tx2); // eve_tx2
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_ftx); // eve_ftx
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi1_a); // eve_fi1_a
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi1_b); // eve_fi1_b
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi1_c); // eve_fi1_c
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi2_a); // eve_fi2_a
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi2_b); // eve_fi2_b
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi2_c); // eve_fi2_c
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi3_a); // eve_fi3_a
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi3_b); // eve_fi3_b
	$this->BuildSearchUrl($sSrchUrl, $evento->eve_fi3_c); // eve_fi3_c
	return $sSrchUrl;
}

// Build search URL
function BuildSearchUrl(&$Url, &$Fld) {
	global $objForm;
	$sWrk = "";
	$FldParm = substr($Fld->FldVar, 2);
	$FldVal = $objForm->GetValue("x_$FldParm");
	$FldOpr = $objForm->GetValue("z_$FldParm");
	$FldCond = $objForm->GetValue("v_$FldParm");
	$FldVal2 = $objForm->GetValue("y_$FldParm");
	$FldOpr2 = $objForm->GetValue("w_$FldParm");
	$FldVal = ew_StripSlashes($FldVal);
	if (is_array($FldVal)) $FldVal = implode(",", $FldVal);
	$FldVal2 = ew_StripSlashes($FldVal2);
	if (is_array($FldVal2)) $FldVal2 = implode(",", $FldVal2);
	$FldOpr = strtoupper(trim($FldOpr));
	$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
	if ($FldOpr == "BETWEEN") {
		$IsValidValue = ($lFldDataType <> EW_DATATYPE_NUMBER) ||
			($lFldDataType == EW_DATATYPE_NUMBER && is_numeric($FldVal) && is_numeric($FldVal2));
		if ($FldVal <> "" && $FldVal2 <> "" && $IsValidValue) {
			$sWrk = "x_" . $FldParm . "=" . urlencode($FldVal) .
				"&y_" . $FldParm . "=" . urlencode($FldVal2) .
				"&z_" . $FldParm . "=" . urlencode($FldOpr);
		}
	} elseif ($FldOpr == "IS NULL" || $FldOpr == "IS NOT NULL") {
		$sWrk = "x_" . $FldParm . "=" . urlencode($FldVal) .
			"&z_" . $FldParm . "=" . urlencode($FldOpr);
	} else {
		$IsValidValue = ($lFldDataType <> EW_DATATYPE_NUMBER) ||
			($lFldDataType == EW_DATATYPE_NUMBER && is_numeric($FldVal));
		if ($FldVal <> "" && $IsValidValue && ew_IsValidOpr($FldOpr, $lFldDataType)) {

			//$FldVal = $this->ConvertSearchValue($Fld, $FldVal);
			$sWrk = "x_" . $FldParm . "=" . urlencode($FldVal) .
				"&z_" . $FldParm . "=" . urlencode($FldOpr);
		}
		$IsValidValue = ($lFldDataType <> EW_DATATYPE_NUMBER) ||
			($lFldDataType == EW_DATATYPE_NUMBER && is_numeric($FldVal2));
		if ($FldVal2 <> "" && $IsValidValue && ew_IsValidOpr($FldOpr2, $lFldDataType)) {

			//$FldVal2 = $this->ConvertSearchValue($Fld, $FldVal2);
			if ($sWrk <> "") $sWrk .= "&v_" . $FldParm . "=" . urlencode($FldCond) . "&";
			$sWrk .= "&y_" . $FldParm . "=" . urlencode($FldVal2) .
				"&w_" . $FldParm . "=" . urlencode($FldOpr2);
		}
	}
	if ($sWrk <> "") {
		if ($Url <> "") $Url .= "&";
		$Url .= $sWrk;
	}
}

// Convert search value for date
function ConvertSearchValue(&$Fld, $FldVal) {
	$Value = $FldVal;
	if ($Fld->FldDataType == EW_DATATYPE_DATE && $FldVal <> "")
		$Value = ew_UnFormatDateTime($FldVal, $Fld->FldDateTimeFormat);
	return $Value;
}

	//  Load search values for validation
	function LoadSearchValues() {
		global $objForm, $evento;

		// Load search values
		// eve_lug

		$evento->eve_lug->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_lug"));
		$evento->eve_lug->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_lug");

		// eve_nom
		$evento->eve_nom->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_nom"));
		$evento->eve_nom->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_nom");

		// eve_des
		$evento->eve_des->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_des"));
		$evento->eve_des->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_des");

		// eve_obj
		$evento->eve_obj->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_obj"));
		$evento->eve_obj->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_obj");

		// eve_res
		$evento->eve_res->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_res"));
		$evento->eve_res->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_res");

		// eve_fei
		$evento->eve_fei->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fei"));
		$evento->eve_fei->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fei");
		$evento->eve_fei->AdvancedSearch->SearchCondition = $objForm->GetValue("v_eve_fei");
		$evento->eve_fei->AdvancedSearch->SearchValue2 = ew_StripSlashes($objForm->GetValue("y_eve_fei"));
		$evento->eve_fei->AdvancedSearch->SearchOperator2 = $objForm->GetValue("w_eve_fei");

		// eve_fef
		$evento->eve_fef->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fef"));
		$evento->eve_fef->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fef");
		$evento->eve_fef->AdvancedSearch->SearchCondition = $objForm->GetValue("v_eve_fef");
		$evento->eve_fef->AdvancedSearch->SearchValue2 = ew_StripSlashes($objForm->GetValue("y_eve_fef"));
		$evento->eve_fef->AdvancedSearch->SearchOperator2 = $objForm->GetValue("w_eve_fef");

		// eve_dis
		$evento->eve_dis->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_dis"));
		$evento->eve_dis->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_dis");

		// eve_com
		$evento->eve_com->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_com"));
		$evento->eve_com->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_com");

		// eve_hom
		$evento->eve_hom->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_hom"));
		$evento->eve_hom->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_hom");

		// eve_dem
		$evento->eve_dem->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_dem"));
		$evento->eve_dem->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_dem");

		// eve_sta
		$evento->eve_sta->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_sta"));
		$evento->eve_sta->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_sta");

		// eve_tx1
		$evento->eve_tx1->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_tx1"));
		$evento->eve_tx1->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_tx1");

		// eve_tit
		$evento->eve_tit->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_tit"));
		$evento->eve_tit->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_tit");

		// eve_tx2
		$evento->eve_tx2->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_tx2"));
		$evento->eve_tx2->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_tx2");

		// eve_ftx
		$evento->eve_ftx->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_ftx"));
		$evento->eve_ftx->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_ftx");

		// eve_fi1_a
		$evento->eve_fi1_a->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi1_a"));
		$evento->eve_fi1_a->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi1_a");

		// eve_fi1_b
		$evento->eve_fi1_b->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi1_b"));
		$evento->eve_fi1_b->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi1_b");

		// eve_fi1_c
		$evento->eve_fi1_c->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi1_c"));
		$evento->eve_fi1_c->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi1_c");

		// eve_fi2_a
		$evento->eve_fi2_a->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi2_a"));
		$evento->eve_fi2_a->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi2_a");

		// eve_fi2_b
		$evento->eve_fi2_b->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi2_b"));
		$evento->eve_fi2_b->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi2_b");

		// eve_fi2_c
		$evento->eve_fi2_c->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi2_c"));
		$evento->eve_fi2_c->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi2_c");

		// eve_fi3_a
		$evento->eve_fi3_a->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi3_a"));
		$evento->eve_fi3_a->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi3_a");

		// eve_fi3_b
		$evento->eve_fi3_b->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi3_b"));
		$evento->eve_fi3_b->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi3_b");

		// eve_fi3_c
		$evento->eve_fi3_c->AdvancedSearch->SearchValue = ew_StripSlashes($objForm->GetValue("x_eve_fi3_c"));
		$evento->eve_fi3_c->AdvancedSearch->SearchOperator = $objForm->GetValue("z_eve_fi3_c");
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $evento;

		// Initialize URLs
		// Call Row_Rendering event

		$evento->Row_Rendering();

		// Common render codes for all row types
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

		// eve_dem
		$evento->eve_dem->CellCssStyle = ""; $evento->eve_dem->CellCssClass = "";
		$evento->eve_dem->CellAttrs = array(); $evento->eve_dem->ViewAttrs = array(); $evento->eve_dem->EditAttrs = array();

		// eve_sta
		$evento->eve_sta->CellCssStyle = ""; $evento->eve_sta->CellCssClass = "";
		$evento->eve_sta->CellAttrs = array(); $evento->eve_sta->ViewAttrs = array(); $evento->eve_sta->EditAttrs = array();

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
		if ($evento->RowType == EW_ROWTYPE_VIEW) { // View row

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

			// eve_dem
			$evento->eve_dem->HrefValue = "";
			$evento->eve_dem->TooltipValue = "";

			// eve_sta
			$evento->eve_sta->HrefValue = "";
			$evento->eve_sta->TooltipValue = "";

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
		} elseif ($evento->RowType == EW_ROWTYPE_SEARCH) { // Search row

			// eve_lug
			$evento->eve_lug->EditCustomAttributes = "";
			$evento->eve_lug->EditValue = ew_HtmlEncode($evento->eve_lug->AdvancedSearch->SearchValue);

			// eve_nom
			$evento->eve_nom->EditCustomAttributes = "";
			$evento->eve_nom->EditValue = ew_HtmlEncode($evento->eve_nom->AdvancedSearch->SearchValue);

			// eve_des
			$evento->eve_des->EditCustomAttributes = "";
			$evento->eve_des->EditValue = ew_HtmlEncode($evento->eve_des->AdvancedSearch->SearchValue);

			// eve_obj
			$evento->eve_obj->EditCustomAttributes = "";
			$evento->eve_obj->EditValue = ew_HtmlEncode($evento->eve_obj->AdvancedSearch->SearchValue);

			// eve_res
			$evento->eve_res->EditCustomAttributes = "";
			$evento->eve_res->EditValue = ew_HtmlEncode($evento->eve_res->AdvancedSearch->SearchValue);

			// eve_fei
			$evento->eve_fei->EditCustomAttributes = "";
			$evento->eve_fei->EditValue = ew_HtmlEncode(ew_FormatDateTime(ew_UnFormatDateTime($evento->eve_fei->AdvancedSearch->SearchValue, 7), 7));
			$evento->eve_fei->EditCustomAttributes = "";
			$evento->eve_fei->EditValue2 = ew_HtmlEncode(ew_FormatDateTime(ew_UnFormatDateTime($evento->eve_fei->AdvancedSearch->SearchValue2, 7), 7));

			// eve_fef
			$evento->eve_fef->EditCustomAttributes = "";
			$evento->eve_fef->EditValue = ew_HtmlEncode(ew_FormatDateTime(ew_UnFormatDateTime($evento->eve_fef->AdvancedSearch->SearchValue, 7), 7));
			$evento->eve_fef->EditCustomAttributes = "";
			$evento->eve_fef->EditValue2 = ew_HtmlEncode(ew_FormatDateTime(ew_UnFormatDateTime($evento->eve_fef->AdvancedSearch->SearchValue2, 7), 7));

			// eve_dis
			$evento->eve_dis->EditCustomAttributes = "";
			$evento->eve_dis->EditValue = ew_HtmlEncode($evento->eve_dis->AdvancedSearch->SearchValue);

			// eve_com
			$evento->eve_com->EditCustomAttributes = "";
			$evento->eve_com->EditValue = ew_HtmlEncode($evento->eve_com->AdvancedSearch->SearchValue);

			// eve_hom
			$evento->eve_hom->EditCustomAttributes = "";
			$evento->eve_hom->EditValue = ew_HtmlEncode($evento->eve_hom->AdvancedSearch->SearchValue);

			// eve_dem
			$evento->eve_dem->EditCustomAttributes = "";
			$evento->eve_dem->EditValue = ew_HtmlEncode($evento->eve_dem->AdvancedSearch->SearchValue);

			// eve_sta
			$evento->eve_sta->EditCustomAttributes = "";
			$arwrk = array();
			$arwrk[] = array("0", "Vigente");
			$arwrk[] = array("1", "Receso");
			$arwrk[] = array("2", "Cancelado");
			$arwrk[] = array("3", "Completado");
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$evento->eve_sta->EditValue = $arwrk;

			// eve_tx1
			$evento->eve_tx1->EditCustomAttributes = "";
			$evento->eve_tx1->EditValue = ew_HtmlEncode($evento->eve_tx1->AdvancedSearch->SearchValue);

			// eve_tit
			$evento->eve_tit->EditCustomAttributes = "";
			$evento->eve_tit->EditValue = ew_HtmlEncode($evento->eve_tit->AdvancedSearch->SearchValue);

			// eve_tx2
			$evento->eve_tx2->EditCustomAttributes = "";
			$evento->eve_tx2->EditValue = ew_HtmlEncode($evento->eve_tx2->AdvancedSearch->SearchValue);

			// eve_ftx
			$evento->eve_ftx->EditCustomAttributes = "";
			$evento->eve_ftx->EditValue = ew_HtmlEncode($evento->eve_ftx->AdvancedSearch->SearchValue);

			// eve_fi1_a
			$evento->eve_fi1_a->EditCustomAttributes = "";
			$evento->eve_fi1_a->EditValue = ew_HtmlEncode($evento->eve_fi1_a->AdvancedSearch->SearchValue);

			// eve_fi1_b
			$evento->eve_fi1_b->EditCustomAttributes = "";
			$evento->eve_fi1_b->EditValue = ew_HtmlEncode($evento->eve_fi1_b->AdvancedSearch->SearchValue);

			// eve_fi1_c
			$evento->eve_fi1_c->EditCustomAttributes = "";
			$evento->eve_fi1_c->EditValue = ew_HtmlEncode($evento->eve_fi1_c->AdvancedSearch->SearchValue);

			// eve_fi2_a
			$evento->eve_fi2_a->EditCustomAttributes = "";
			$evento->eve_fi2_a->EditValue = ew_HtmlEncode($evento->eve_fi2_a->AdvancedSearch->SearchValue);

			// eve_fi2_b
			$evento->eve_fi2_b->EditCustomAttributes = "";
			$evento->eve_fi2_b->EditValue = ew_HtmlEncode($evento->eve_fi2_b->AdvancedSearch->SearchValue);

			// eve_fi2_c
			$evento->eve_fi2_c->EditCustomAttributes = "";
			$evento->eve_fi2_c->EditValue = ew_HtmlEncode($evento->eve_fi2_c->AdvancedSearch->SearchValue);

			// eve_fi3_a
			$evento->eve_fi3_a->EditCustomAttributes = "";
			$evento->eve_fi3_a->EditValue = ew_HtmlEncode($evento->eve_fi3_a->AdvancedSearch->SearchValue);

			// eve_fi3_b
			$evento->eve_fi3_b->EditCustomAttributes = "";
			$evento->eve_fi3_b->EditValue = ew_HtmlEncode($evento->eve_fi3_b->AdvancedSearch->SearchValue);

			// eve_fi3_c
			$evento->eve_fi3_c->EditCustomAttributes = "";
			$evento->eve_fi3_c->EditValue = ew_HtmlEncode($evento->eve_fi3_c->AdvancedSearch->SearchValue);
		}

		// Call Row Rendered event
		if ($evento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$evento->Row_Rendered();
	}

	// Validate search
	function ValidateSearch() {
		global $gsSearchError, $evento;

		// Initialize
		$gsSearchError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return TRUE;
		if (!ew_CheckEuroDate($evento->eve_fei->AdvancedSearch->SearchValue)) {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $evento->eve_fei->FldErrMsg();
		}
		if (!ew_CheckEuroDate($evento->eve_fei->AdvancedSearch->SearchValue2)) {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $evento->eve_fei->FldErrMsg();
		}
		if (!ew_CheckEuroDate($evento->eve_fef->AdvancedSearch->SearchValue)) {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $evento->eve_fef->FldErrMsg();
		}
		if (!ew_CheckEuroDate($evento->eve_fef->AdvancedSearch->SearchValue2)) {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $evento->eve_fef->FldErrMsg();
		}
		if (!ew_CheckInteger($evento->eve_hom->AdvancedSearch->SearchValue)) {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $evento->eve_hom->FldErrMsg();
		}
		if (!ew_CheckInteger($evento->eve_dem->AdvancedSearch->SearchValue)) {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $evento->eve_dem->FldErrMsg();
		}

		// Return validate result
		$ValidateSearch = ($gsSearchError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateSearch = $ValidateSearch && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $sFormCustomError;
		}
		return $ValidateSearch;
	}

	// Load advanced search
	function LoadAdvancedSearch() {
		global $evento;
		$evento->eve_lug->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_lug");
		$evento->eve_nom->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_nom");
		$evento->eve_des->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_des");
		$evento->eve_obj->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_obj");
		$evento->eve_res->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_res");
		$evento->eve_fei->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fei");
		$evento->eve_fei->AdvancedSearch->SearchOperator = $evento->getAdvancedSearch("z_eve_fei");
		$evento->eve_fei->AdvancedSearch->SearchValue2 = $evento->getAdvancedSearch("y_eve_fei");
		$evento->eve_fef->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fef");
		$evento->eve_fef->AdvancedSearch->SearchOperator = $evento->getAdvancedSearch("z_eve_fef");
		$evento->eve_fef->AdvancedSearch->SearchValue2 = $evento->getAdvancedSearch("y_eve_fef");
		$evento->eve_dis->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_dis");
		$evento->eve_com->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_com");
		$evento->eve_hom->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_hom");
		$evento->eve_dem->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_dem");
		$evento->eve_sta->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_sta");
		$evento->eve_tx1->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_tx1");
		$evento->eve_tit->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_tit");
		$evento->eve_tx2->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_tx2");
		$evento->eve_ftx->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_ftx");
		$evento->eve_fi1_a->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi1_a");
		$evento->eve_fi1_b->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi1_b");
		$evento->eve_fi1_c->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi1_c");
		$evento->eve_fi2_a->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi2_a");
		$evento->eve_fi2_b->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi2_b");
		$evento->eve_fi2_c->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi2_c");
		$evento->eve_fi3_a->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi3_a");
		$evento->eve_fi3_b->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi3_b");
		$evento->eve_fi3_c->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi3_c");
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
