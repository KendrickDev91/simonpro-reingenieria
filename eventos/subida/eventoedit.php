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
$evento_edit = new cevento_edit();
$Page =& $evento_edit;

// Page init
$evento_edit->Page_Init();

// Page main
$evento_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var evento_edit = new ew_Page("evento_edit");

// page properties
evento_edit.PageID = "edit"; // page ID
evento_edit.FormID = "feventoedit"; // form ID
var EW_PAGE_ID = evento_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
evento_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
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
evento_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_edit.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script type="text/javascript">
<!--
var ew_DHTMLEditors = [];

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento->TableCaption() ?><br><br>
<a href="<?php echo $evento->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_edit->ShowMessage();
?>
<form name="feventoedit" id="feventoedit" action="<?php echo ew_CurrentPage() ?>" method="post" enctype="multipart/form-data" onsubmit="return evento_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="evento">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($evento->eve_lo1->Visible) { // eve_lo1 ?>
	<tr<?php echo $evento->eve_lo1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_lo1->FldCaption() ?></td>
		<td<?php echo $evento->eve_lo1->CellAttributes() ?>><span id="el_eve_lo1">
<div id="old_x_eve_lo1">
<?php if ($evento->eve_lo1->HrefValue <> "" || $evento->eve_lo1->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_lo1->UploadPath, FALSE) . $evento->eve_lo1->Upload->DbValue) ?>&width=<?php echo $evento->eve_lo1->ImageWidth ?>&height=<?php echo $evento->eve_lo1->ImageHeight ?>" border=0<?php echo $evento->eve_lo1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_lo1->UploadPath, FALSE) . $evento->eve_lo1->Upload->DbValue) ?>&width=<?php echo $evento->eve_lo1->ImageWidth ?>&height=<?php echo $evento->eve_lo1->ImageHeight ?>" border=0<?php echo $evento->eve_lo1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</div>
<div id="new_x_eve_lo1">
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<label><input type="radio" name="a_eve_lo1" id="a_eve_lo1" value="1" checked="checked"><?php echo $Language->Phrase("Keep") ?></label>&nbsp;
<label><input type="radio" name="a_eve_lo1" id="a_eve_lo1" value="2"><?php echo $Language->Phrase("Remove") ?></label>&nbsp;
<label><input type="radio" name="a_eve_lo1" id="a_eve_lo1" value="3"><?php echo $Language->Phrase("Replace") ?><br></label>
<?php $evento->eve_lo1->EditAttrs["onchange"] = "this.form.a_eve_lo1[2].checked=true;" . @$evento->eve_lo1->EditAttrs["onchange"]; ?>
<?php } else { ?>
<input type="hidden" name="a_eve_lo1" id="a_eve_lo1" value="3">
<?php } ?>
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
<div id="old_x_eve_fi1">
<?php if ($evento->eve_fi1->HrefValue <> "" || $evento->eve_fi1->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi1->UploadPath, FALSE) . $evento->eve_fi1->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi1->ImageWidth ?>&height=<?php echo $evento->eve_fi1->ImageHeight ?>" border=0<?php echo $evento->eve_fi1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi1->UploadPath, FALSE) . $evento->eve_fi1->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi1->ImageWidth ?>&height=<?php echo $evento->eve_fi1->ImageHeight ?>" border=0<?php echo $evento->eve_fi1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</div>
<div id="new_x_eve_fi1">
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<label><input type="radio" name="a_eve_fi1" id="a_eve_fi1" value="1" checked="checked"><?php echo $Language->Phrase("Keep") ?></label>&nbsp;
<label><input type="radio" name="a_eve_fi1" id="a_eve_fi1" value="2"><?php echo $Language->Phrase("Remove") ?></label>&nbsp;
<label><input type="radio" name="a_eve_fi1" id="a_eve_fi1" value="3"><?php echo $Language->Phrase("Replace") ?><br></label>
<?php $evento->eve_fi1->EditAttrs["onchange"] = "this.form.a_eve_fi1[2].checked=true;" . @$evento->eve_fi1->EditAttrs["onchange"]; ?>
<?php } else { ?>
<input type="hidden" name="a_eve_fi1" id="a_eve_fi1" value="3">
<?php } ?>
<input type="file" name="x_eve_fi1" id="x_eve_fi1" title="<?php echo $evento->eve_fi1->FldTitle() ?>" size="30"<?php echo $evento->eve_fi1->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_fi1->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2->Visible) { // eve_fi2 ?>
	<tr<?php echo $evento->eve_fi2->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2->CellAttributes() ?>><span id="el_eve_fi2">
<div id="old_x_eve_fi2">
<?php if ($evento->eve_fi2->HrefValue <> "" || $evento->eve_fi2->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi2->UploadPath, FALSE) . $evento->eve_fi2->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi2->ImageWidth ?>&height=<?php echo $evento->eve_fi2->ImageHeight ?>" border=0<?php echo $evento->eve_fi2->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi2->UploadPath, FALSE) . $evento->eve_fi2->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi2->ImageWidth ?>&height=<?php echo $evento->eve_fi2->ImageHeight ?>" border=0<?php echo $evento->eve_fi2->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</div>
<div id="new_x_eve_fi2">
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<label><input type="radio" name="a_eve_fi2" id="a_eve_fi2" value="1" checked="checked"><?php echo $Language->Phrase("Keep") ?></label>&nbsp;
<label><input type="radio" name="a_eve_fi2" id="a_eve_fi2" value="2"><?php echo $Language->Phrase("Remove") ?></label>&nbsp;
<label><input type="radio" name="a_eve_fi2" id="a_eve_fi2" value="3"><?php echo $Language->Phrase("Replace") ?><br></label>
<?php $evento->eve_fi2->EditAttrs["onchange"] = "this.form.a_eve_fi2[2].checked=true;" . @$evento->eve_fi2->EditAttrs["onchange"]; ?>
<?php } else { ?>
<input type="hidden" name="a_eve_fi2" id="a_eve_fi2" value="3">
<?php } ?>
<input type="file" name="x_eve_fi2" id="x_eve_fi2" title="<?php echo $evento->eve_fi2->FldTitle() ?>" size="30"<?php echo $evento->eve_fi2->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_fi2->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3->Visible) { // eve_fi3 ?>
	<tr<?php echo $evento->eve_fi3->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3->CellAttributes() ?>><span id="el_eve_fi3">
<div id="old_x_eve_fi3">
<?php if ($evento->eve_fi3->HrefValue <> "" || $evento->eve_fi3->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi3->UploadPath, FALSE) . $evento->eve_fi3->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi3->ImageWidth ?>&height=<?php echo $evento->eve_fi3->ImageHeight ?>" border=0<?php echo $evento->eve_fi3->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi3->UploadPath, FALSE) . $evento->eve_fi3->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi3->ImageWidth ?>&height=<?php echo $evento->eve_fi3->ImageHeight ?>" border=0<?php echo $evento->eve_fi3->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</div>
<div id="new_x_eve_fi3">
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<label><input type="radio" name="a_eve_fi3" id="a_eve_fi3" value="1" checked="checked"><?php echo $Language->Phrase("Keep") ?></label>&nbsp;
<label><input type="radio" name="a_eve_fi3" id="a_eve_fi3" value="2"><?php echo $Language->Phrase("Remove") ?></label>&nbsp;
<label><input type="radio" name="a_eve_fi3" id="a_eve_fi3" value="3"><?php echo $Language->Phrase("Replace") ?><br></label>
<?php $evento->eve_fi3->EditAttrs["onchange"] = "this.form.a_eve_fi3[2].checked=true;" . @$evento->eve_fi3->EditAttrs["onchange"]; ?>
<?php } else { ?>
<input type="hidden" name="a_eve_fi3" id="a_eve_fi3" value="3">
<?php } ?>
<input type="file" name="x_eve_fi3" id="x_eve_fi3" title="<?php echo $evento->eve_fi3->FldTitle() ?>" size="30"<?php echo $evento->eve_fi3->EditAttributes() ?>>
</div>
</span><?php echo $evento->eve_fi3->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<input type="hidden" name="x_eve_cod" id="x_eve_cod" value="<?php echo ew_HtmlEncode($evento->eve_cod->CurrentValue) ?>">
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("EditBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$evento_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'evento';

	// Page object name
	var $PageObjName = 'evento_edit';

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
	function cevento_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento)
		$GLOBALS["evento"] = new cevento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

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
	var $sDbMasterFilter;
	var $sDbDetailFilter;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $evento;

		// Load key from QueryString
		if (@$_GET["eve_cod"] <> "")
			$evento->eve_cod->setQueryStringValue($_GET["eve_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$evento->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->GetUploadFiles(); // Get upload files
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$evento->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$evento->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$evento->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($evento->eve_cod->CurrentValue == "")
			$this->Page_Terminate("eventolist.php"); // Invalid key, return to list
		switch ($evento->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("eventolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$evento->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $evento->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$evento->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$evento->RowType = EW_ROWTYPE_EDIT; // Render as Edit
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

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $evento;
		$evento->eve_tx1->setFormValue(html_entity_decode($objForm->GetValue("x_eve_tx1")));
		$evento->eve_tit->setFormValue(html_entity_decode($objForm->GetValue("x_eve_tit")));
		$evento->eve_tx2->setFormValue(html_entity_decode($objForm->GetValue("x_eve_tx2")));
		$evento->eve_ftx->setFormValue($objForm->GetValue("x_eve_ftx"));
		$evento->eve_fi1_a->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi1_a")));
		$evento->eve_fi1_b->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi1_b")));
		$evento->eve_fi1_c->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi1_c")));
		$evento->eve_fi2_a->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi2_a")));
		$evento->eve_fi2_b->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi2_b")));
		$evento->eve_fi2_c->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi2_c")));
		$evento->eve_fi3_a->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi3_a")));
		$evento->eve_fi3_b->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi3_b")));
		$evento->eve_fi3_c->setFormValue(html_entity_decode($objForm->GetValue("x_eve_fi3_c")));
		$evento->eve_cod->setFormValue($objForm->GetValue("x_eve_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $evento;
		$evento->eve_cod->CurrentValue = $evento->eve_cod->FormValue;
		$this->LoadRow();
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
		$evento->eve_lug->setDbValue(html_entity_decode($rs->fields('eve_lug')));
		$evento->eve_nom->setDbValue(html_entity_decode($rs->fields('eve_nom')));
		$evento->eve_des->setDbValue(html_entity_decode($rs->fields('eve_des')));
		$evento->eve_obj->setDbValue(html_entity_decode($rs->fields('eve_obj')));
		$evento->eve_res->setDbValue(html_entity_decode($rs->fields('eve_res')));
		$evento->eve_dur->setDbValue($rs->fields('eve_dur'));
		$evento->eve_fei->setDbValue($rs->fields('eve_fei'));
		$evento->eve_fef->setDbValue($rs->fields('eve_fef'));
		$evento->eve_dis->setDbValue($rs->fields('eve_dis'));
		$evento->eve_com->setDbValue($rs->fields('eve_com'));
		$evento->eve_hom->setDbValue($rs->fields('eve_hom'));
		$evento->eve_muj->setDbValue($rs->fields('eve_muj'));
		$evento->eve_for->setDbValue(html_entity_decode($rs->fields('eve_for')));
		$evento->eve_dem->setDbValue(html_entity_decode($rs->fields('eve_dem')));
		$evento->eve_sta->setDbValue($rs->fields('eve_sta'));
		$evento->eve_lo1->Upload->DbValue = $rs->fields('eve_lo1');
		$evento->eve_tx1->setDbValue(html_entity_decode($rs->fields('eve_tx1')));
		$evento->eve_tit->setDbValue(html_entity_decode($rs->fields('eve_tit')));
		$evento->eve_tx2->setDbValue(html_entity_decode($rs->fields('eve_tx2')));
		$evento->eve_ftx->setDbValue($rs->fields('eve_ftx'));
		$evento->eve_fi1_a->setDbValue(html_entity_decode($rs->fields('eve_fi1_a')));
		$evento->eve_fi1_b->setDbValue(html_entity_decode($rs->fields('eve_fi1_b')));
		$evento->eve_fi1_c->setDbValue(html_entity_decode($rs->fields('eve_fi1_c')));
		$evento->eve_fi2_a->setDbValue(html_entity_decode($rs->fields('eve_fi2_a')));
		$evento->eve_fi2_b->setDbValue(html_entity_decode($rs->fields('eve_fi2_b')));
		$evento->eve_fi2_c->setDbValue(html_entity_decode($rs->fields('eve_fi2_c')));
		$evento->eve_fi3_a->setDbValue(html_entity_decode($rs->fields('eve_fi3_a')));
		$evento->eve_fi3_b->setDbValue(html_entity_decode($rs->fields('eve_fi3_b')));
		$evento->eve_fi3_c->setDbValue(html_entity_decode($rs->fields('eve_fi3_c')));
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
		} elseif ($evento->RowType == EW_ROWTYPE_EDIT) { // Edit row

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

			// Edit refer script
			// eve_lo1

			$evento->eve_lo1->HrefValue = "";

			// eve_tx1
			$evento->eve_tx1->HrefValue = "";

			// eve_tit
			$evento->eve_tit->HrefValue = "";

			// eve_tx2
			$evento->eve_tx2->HrefValue = "";

			// eve_ftx
			$evento->eve_ftx->HrefValue = "";

			// eve_fi1_a
			$evento->eve_fi1_a->HrefValue = "";

			// eve_fi1_b
			$evento->eve_fi1_b->HrefValue = "";

			// eve_fi1_c
			$evento->eve_fi1_c->HrefValue = "";

			// eve_fi2_a
			$evento->eve_fi2_a->HrefValue = "";

			// eve_fi2_b
			$evento->eve_fi2_b->HrefValue = "";

			// eve_fi2_c
			$evento->eve_fi2_c->HrefValue = "";

			// eve_fi3_a
			$evento->eve_fi3_a->HrefValue = "";

			// eve_fi3_b
			$evento->eve_fi3_b->HrefValue = "";

			// eve_fi3_c
			$evento->eve_fi3_c->HrefValue = "";

			// eve_fi1
			$evento->eve_fi1->HrefValue = "";

			// eve_fi2
			$evento->eve_fi2->HrefValue = "";

			// eve_fi3
			$evento->eve_fi3->HrefValue = "";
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

	// Update record based on key values
	function EditRow() {
		global $conn, $Security, $Language, $evento;
		$sFilter = $evento->KeyFilter();
		$evento->CurrentFilter = $sFilter;
		$sSql = $evento->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE)
			return FALSE;
		if ($rs->EOF) {
			$EditRow = FALSE; // Update Failed
		} else {

			// Save old values
			$rsold =& $rs->fields;
			$rsnew = array();

			// eve_lo1
			$evento->eve_lo1->Upload->SaveToSession(); // Save file value to Session
						if ($evento->eve_lo1->Upload->Action == "2" || $evento->eve_lo1->Upload->Action == "3") { // Update/Remove
			$evento->eve_lo1->Upload->DbValue = $rs->fields('eve_lo1'); // Get original value
			if (is_null($evento->eve_lo1->Upload->Value)) {
				$rsnew['eve_lo1'] = NULL;
			} else {
				$rsnew['eve_lo1'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_lo1->UploadPath), $evento->eve_lo1->Upload->FileName);
			}
			$evento->eve_lo1->ImageWidth = 120; // Resize width
			$evento->eve_lo1->ImageHeight = 0; // Resize height
			}

			// eve_tx1
			$evento->eve_tx1->SetDbValueDef($rsnew, htmlentities($evento->eve_tx1->CurrentValue), NULL, FALSE);

			// eve_tit
			$evento->eve_tit->SetDbValueDef($rsnew, htmlentities($evento->eve_tit->CurrentValue), NULL, FALSE);

			// eve_tx2
			$evento->eve_tx2->SetDbValueDef($rsnew, htmlentities($evento->eve_tx2->CurrentValue), NULL, FALSE);

			// eve_ftx
			$evento->eve_ftx->SetDbValueDef($rsnew, $evento->eve_ftx->CurrentValue, NULL, FALSE);

			// eve_fi1_a
			$evento->eve_fi1_a->SetDbValueDef($rsnew, htmlentities($evento->eve_fi1_a->CurrentValue), NULL, FALSE);

			// eve_fi1_b
			$evento->eve_fi1_b->SetDbValueDef($rsnew, htmlentities($evento->eve_fi1_b->CurrentValue), NULL, FALSE);

			// eve_fi1_c
			$evento->eve_fi1_c->SetDbValueDef($rsnew, htmlentities($evento->eve_fi1_c->CurrentValue), NULL, FALSE);

			// eve_fi2_a
			$evento->eve_fi2_a->SetDbValueDef($rsnew, htmlentities($evento->eve_fi2_a->CurrentValue), NULL, FALSE);

			// eve_fi2_b
			$evento->eve_fi2_b->SetDbValueDef($rsnew, htmlentities($evento->eve_fi2_b->CurrentValue), NULL, FALSE);

			// eve_fi2_c
			$evento->eve_fi2_c->SetDbValueDef($rsnew, htmlentities($evento->eve_fi2_c->CurrentValue), NULL, FALSE);

			// eve_fi3_a
			$evento->eve_fi3_a->SetDbValueDef($rsnew, htmlentities($evento->eve_fi3_a->CurrentValue), NULL, FALSE);

			// eve_fi3_b
			$evento->eve_fi3_b->SetDbValueDef($rsnew, htmlentities($evento->eve_fi3_b->CurrentValue), NULL, FALSE);

			// eve_fi3_c
			$evento->eve_fi3_c->SetDbValueDef($rsnew, htmlentities($evento->eve_fi3_c->CurrentValue), NULL, FALSE);

			// eve_fi1
			$evento->eve_fi1->Upload->SaveToSession(); // Save file value to Session
						if ($evento->eve_fi1->Upload->Action == "2" || $evento->eve_fi1->Upload->Action == "3") { // Update/Remove
			$evento->eve_fi1->Upload->DbValue = $rs->fields('eve_fi1'); // Get original value
			if (is_null($evento->eve_fi1->Upload->Value)) {
				$rsnew['eve_fi1'] = NULL;
			} else {
				$rsnew['eve_fi1'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_fi1->UploadPath), $evento->eve_fi1->Upload->FileName);
			}
			$evento->eve_fi1->ImageWidth = 120; // Resize width
			$evento->eve_fi1->ImageHeight = 0; // Resize height
			}

			// eve_fi2
			$evento->eve_fi2->Upload->SaveToSession(); // Save file value to Session
						if ($evento->eve_fi2->Upload->Action == "2" || $evento->eve_fi2->Upload->Action == "3") { // Update/Remove
			$evento->eve_fi2->Upload->DbValue = $rs->fields('eve_fi2'); // Get original value
			if (is_null($evento->eve_fi2->Upload->Value)) {
				$rsnew['eve_fi2'] = NULL;
			} else {
				$rsnew['eve_fi2'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_fi2->UploadPath), $evento->eve_fi2->Upload->FileName);
			}
			$evento->eve_fi2->ImageWidth = 120; // Resize width
			$evento->eve_fi2->ImageHeight = 0; // Resize height
			}

			// eve_fi3
			$evento->eve_fi3->Upload->SaveToSession(); // Save file value to Session
						if ($evento->eve_fi3->Upload->Action == "2" || $evento->eve_fi3->Upload->Action == "3") { // Update/Remove
			$evento->eve_fi3->Upload->DbValue = $rs->fields('eve_fi3'); // Get original value
			if (is_null($evento->eve_fi3->Upload->Value)) {
				$rsnew['eve_fi3'] = NULL;
			} else {
				$rsnew['eve_fi3'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $evento->eve_fi3->UploadPath), $evento->eve_fi3->Upload->FileName);
			}
			$evento->eve_fi3->ImageWidth = 120; // Resize width
			$evento->eve_fi3->ImageHeight = 0; // Resize height
			}

			// Call Row Updating event
			$bUpdateRow = $evento->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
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
				$EditRow = $conn->Execute($evento->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($evento->CancelMessage <> "") {
					$this->setMessage($evento->CancelMessage);
					$evento->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$evento->Row_Updated($rsold, $rsnew);
		$rs->Close();

		// eve_lo1
		$evento->eve_lo1->Upload->RemoveFromSession(); // Remove file value from Session

		// eve_fi1
		$evento->eve_fi1->Upload->RemoveFromSession(); // Remove file value from Session

		// eve_fi2
		$evento->eve_fi2->Upload->RemoveFromSession(); // Remove file value from Session

		// eve_fi3
		$evento->eve_fi3->Upload->RemoveFromSession(); // Remove file value from Session
		return $EditRow;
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
