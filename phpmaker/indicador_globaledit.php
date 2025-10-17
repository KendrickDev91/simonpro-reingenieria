<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "indicador_globalinfo.php" ?>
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
$indicador_global_edit = new cindicador_global_edit();
$Page =& $indicador_global_edit;

// Page init
$indicador_global_edit->Page_Init();

// Page main
$indicador_global_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var indicador_global_edit = new ew_Page("indicador_global_edit");

// page properties
indicador_global_edit.PageID = "edit"; // page ID
indicador_global_edit.FormID = "findicador_globaledit"; // form ID
var EW_PAGE_ID = indicador_global_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
indicador_global_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_igl_uni_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($indicador_global->igl_uni_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_igl_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($indicador_global->igl_nom->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_igl_des"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($indicador_global->igl_des->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_igl_def"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($indicador_global->igl_def->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_igl_ord"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($indicador_global->igl_ord->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
indicador_global_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
indicador_global_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
indicador_global_edit.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $indicador_global->TableCaption() ?><br><br>
<a href="<?php echo $indicador_global->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$indicador_global_edit->ShowMessage();
?>
<form name="findicador_globaledit" id="findicador_globaledit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return indicador_global_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="indicador_global">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($indicador_global->igl_cod->Visible) { // igl_cod ?>
	<tr<?php echo $indicador_global->igl_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_cod->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_cod->CellAttributes() ?>><span id="el_igl_cod">
<div<?php echo $indicador_global->igl_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_cod->EditValue ?></div><input type="hidden" name="x_igl_cod" id="x_igl_cod" value="<?php echo ew_HtmlEncode($indicador_global->igl_cod->CurrentValue) ?>">
</span><?php echo $indicador_global->igl_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_uni_cod->Visible) { // igl_uni_cod ?>
	<tr<?php echo $indicador_global->igl_uni_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_uni_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $indicador_global->igl_uni_cod->CellAttributes() ?>><span id="el_igl_uni_cod">
<select id="x_igl_uni_cod" name="x_igl_uni_cod" title="<?php echo $indicador_global->igl_uni_cod->FldTitle() ?>"<?php echo $indicador_global->igl_uni_cod->EditAttributes() ?>>
<?php
if (is_array($indicador_global->igl_uni_cod->EditValue)) {
	$arwrk = $indicador_global->igl_uni_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($indicador_global->igl_uni_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $indicador_global->igl_uni_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_nom->Visible) { // igl_nom ?>
	<tr<?php echo $indicador_global->igl_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $indicador_global->igl_nom->CellAttributes() ?>><span id="el_igl_nom">
<textarea name="x_igl_nom" id="x_igl_nom" title="<?php echo $indicador_global->igl_nom->FldTitle() ?>" cols="35" rows="4"<?php echo $indicador_global->igl_nom->EditAttributes() ?>><?php echo $indicador_global->igl_nom->EditValue ?></textarea>
</span><?php echo $indicador_global->igl_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_des->Visible) { // igl_des ?>
	<tr<?php echo $indicador_global->igl_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_des->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $indicador_global->igl_des->CellAttributes() ?>><span id="el_igl_des">
<textarea name="x_igl_des" id="x_igl_des" title="<?php echo $indicador_global->igl_des->FldTitle() ?>" cols="35" rows="4"<?php echo $indicador_global->igl_des->EditAttributes() ?>><?php echo $indicador_global->igl_des->EditValue ?></textarea>
</span><?php echo $indicador_global->igl_des->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_def->Visible) { // igl_def ?>
	<tr<?php echo $indicador_global->igl_def->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_def->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $indicador_global->igl_def->CellAttributes() ?>><span id="el_igl_def">
<textarea name="x_igl_def" id="x_igl_def" title="<?php echo $indicador_global->igl_def->FldTitle() ?>" cols="35" rows="4"<?php echo $indicador_global->igl_def->EditAttributes() ?>><?php echo $indicador_global->igl_def->EditValue ?></textarea>
</span><?php echo $indicador_global->igl_def->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_mca->Visible) { // igl_mca ?>
	<tr<?php echo $indicador_global->igl_mca->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_mca->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_mca->CellAttributes() ?>><span id="el_igl_mca">
<textarea name="x_igl_mca" id="x_igl_mca" title="<?php echo $indicador_global->igl_mca->FldTitle() ?>" cols="35" rows="4"<?php echo $indicador_global->igl_mca->EditAttributes() ?>><?php echo $indicador_global->igl_mca->EditValue ?></textarea>
</span><?php echo $indicador_global->igl_mca->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_mve->Visible) { // igl_mve ?>
	<tr<?php echo $indicador_global->igl_mve->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_mve->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_mve->CellAttributes() ?>><span id="el_igl_mve">
<textarea name="x_igl_mve" id="x_igl_mve" title="<?php echo $indicador_global->igl_mve->FldTitle() ?>" cols="35" rows="4"<?php echo $indicador_global->igl_mve->EditAttributes() ?>><?php echo $indicador_global->igl_mve->EditValue ?></textarea>
</span><?php echo $indicador_global->igl_mve->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_fue->Visible) { // igl_fue ?>
	<tr<?php echo $indicador_global->igl_fue->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_fue->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_fue->CellAttributes() ?>><span id="el_igl_fue">
<textarea name="x_igl_fue" id="x_igl_fue" title="<?php echo $indicador_global->igl_fue->FldTitle() ?>" cols="35" rows="4"<?php echo $indicador_global->igl_fue->EditAttributes() ?>><?php echo $indicador_global->igl_fue->EditValue ?></textarea>
</span><?php echo $indicador_global->igl_fue->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_tip->Visible) { // igl_tip ?>
	<tr<?php echo $indicador_global->igl_tip->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_tip->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $indicador_global->igl_tip->CellAttributes() ?>><span id="el_igl_tip">
<select id="x_igl_tip" name="x_igl_tip" title="<?php echo $indicador_global->igl_tip->FldTitle() ?>"<?php echo $indicador_global->igl_tip->EditAttributes() ?>>
<?php
if (is_array($indicador_global->igl_tip->EditValue)) {
	$arwrk = $indicador_global->igl_tip->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($indicador_global->igl_tip->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $indicador_global->igl_tip->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_cal->Visible) { // igl_cal ?>
	<tr<?php echo $indicador_global->igl_cal->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_cal->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_cal->CellAttributes() ?>><span id="el_igl_cal">
<select id="x_igl_cal" name="x_igl_cal" title="<?php echo $indicador_global->igl_cal->FldTitle() ?>"<?php echo $indicador_global->igl_cal->EditAttributes() ?>>
<?php
if (is_array($indicador_global->igl_cal->EditValue)) {
	$arwrk = $indicador_global->igl_cal->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($indicador_global->igl_cal->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $indicador_global->igl_cal->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_ord->Visible) { // igl_ord ?>
	<tr<?php echo $indicador_global->igl_ord->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_ord->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $indicador_global->igl_ord->CellAttributes() ?>><span id="el_igl_ord">
<input type="text" name="x_igl_ord" id="x_igl_ord" title="<?php echo $indicador_global->igl_ord->FldTitle() ?>" size="30" value="<?php echo $indicador_global->igl_ord->EditValue ?>"<?php echo $indicador_global->igl_ord->EditAttributes() ?>>
</span><?php echo $indicador_global->igl_ord->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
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
$indicador_global_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cindicador_global_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'indicador_global';

	// Page object name
	var $PageObjName = 'indicador_global_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $indicador_global;
		if ($indicador_global->UseTokenInUrl) $PageUrl .= "t=" . $indicador_global->TableVar . "&"; // Add page token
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
		global $objForm, $indicador_global;
		if ($indicador_global->UseTokenInUrl) {
			if ($objForm)
				return ($indicador_global->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($indicador_global->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cindicador_global_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (indicador_global)
		$GLOBALS["indicador_global"] = new cindicador_global();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'indicador_global', TRUE);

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
		global $indicador_global;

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
		global $objForm, $Language, $gsFormError, $indicador_global;

		// Load key from QueryString
		if (@$_GET["igl_cod"] <> "")
			$indicador_global->igl_cod->setQueryStringValue($_GET["igl_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$indicador_global->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$indicador_global->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$indicador_global->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$indicador_global->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($indicador_global->igl_cod->CurrentValue == "")
			$this->Page_Terminate("indicador_globallist.php"); // Invalid key, return to list
		switch ($indicador_global->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("indicador_globallist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$indicador_global->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $indicador_global->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$indicador_global->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$indicador_global->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $indicador_global;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $indicador_global;
		$indicador_global->igl_cod->setFormValue($objForm->GetValue("x_igl_cod"));
		$indicador_global->igl_uni_cod->setFormValue($objForm->GetValue("x_igl_uni_cod"));
		$indicador_global->igl_nom->setFormValue($objForm->GetValue("x_igl_nom"));
		$indicador_global->igl_des->setFormValue($objForm->GetValue("x_igl_des"));
		$indicador_global->igl_def->setFormValue($objForm->GetValue("x_igl_def"));
		$indicador_global->igl_mca->setFormValue($objForm->GetValue("x_igl_mca"));
		$indicador_global->igl_mve->setFormValue($objForm->GetValue("x_igl_mve"));
		$indicador_global->igl_fue->setFormValue($objForm->GetValue("x_igl_fue"));
		$indicador_global->igl_tip->setFormValue($objForm->GetValue("x_igl_tip"));
		$indicador_global->igl_cal->setFormValue($objForm->GetValue("x_igl_cal"));
		$indicador_global->igl_ord->setFormValue($objForm->GetValue("x_igl_ord"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $indicador_global;
		$this->LoadRow();
		$indicador_global->igl_cod->CurrentValue = $indicador_global->igl_cod->FormValue;
		$indicador_global->igl_uni_cod->CurrentValue = $indicador_global->igl_uni_cod->FormValue;
		$indicador_global->igl_nom->CurrentValue = $indicador_global->igl_nom->FormValue;
		$indicador_global->igl_des->CurrentValue = $indicador_global->igl_des->FormValue;
		$indicador_global->igl_def->CurrentValue = $indicador_global->igl_def->FormValue;
		$indicador_global->igl_mca->CurrentValue = $indicador_global->igl_mca->FormValue;
		$indicador_global->igl_mve->CurrentValue = $indicador_global->igl_mve->FormValue;
		$indicador_global->igl_fue->CurrentValue = $indicador_global->igl_fue->FormValue;
		$indicador_global->igl_tip->CurrentValue = $indicador_global->igl_tip->FormValue;
		$indicador_global->igl_cal->CurrentValue = $indicador_global->igl_cal->FormValue;
		$indicador_global->igl_ord->CurrentValue = $indicador_global->igl_ord->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $indicador_global;
		$sFilter = $indicador_global->KeyFilter();

		// Call Row Selecting event
		$indicador_global->Row_Selecting($sFilter);

		// Load SQL based on filter
		$indicador_global->CurrentFilter = $sFilter;
		$sSql = $indicador_global->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$indicador_global->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $indicador_global;
		$indicador_global->igl_cod->setDbValue($rs->fields('igl_cod'));
		$indicador_global->igl_uni_cod->setDbValue($rs->fields('igl_uni_cod'));
		$indicador_global->igl_nom->setDbValue($rs->fields('igl_nom'));
		$indicador_global->igl_des->setDbValue($rs->fields('igl_des'));
		$indicador_global->igl_def->setDbValue($rs->fields('igl_def'));
		$indicador_global->igl_mca->setDbValue($rs->fields('igl_mca'));
		$indicador_global->igl_mve->setDbValue($rs->fields('igl_mve'));
		$indicador_global->igl_fue->setDbValue($rs->fields('igl_fue'));
		$indicador_global->igl_tip->setDbValue($rs->fields('igl_tip'));
		$indicador_global->igl_cal->setDbValue($rs->fields('igl_cal'));
		$indicador_global->igl_ord->setDbValue($rs->fields('igl_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $indicador_global;

		// Initialize URLs
		// Call Row_Rendering event

		$indicador_global->Row_Rendering();

		// Common render codes for all row types
		// igl_cod

		$indicador_global->igl_cod->CellCssStyle = ""; $indicador_global->igl_cod->CellCssClass = "";
		$indicador_global->igl_cod->CellAttrs = array(); $indicador_global->igl_cod->ViewAttrs = array(); $indicador_global->igl_cod->EditAttrs = array();

		// igl_uni_cod
		$indicador_global->igl_uni_cod->CellCssStyle = ""; $indicador_global->igl_uni_cod->CellCssClass = "";
		$indicador_global->igl_uni_cod->CellAttrs = array(); $indicador_global->igl_uni_cod->ViewAttrs = array(); $indicador_global->igl_uni_cod->EditAttrs = array();

		// igl_nom
		$indicador_global->igl_nom->CellCssStyle = ""; $indicador_global->igl_nom->CellCssClass = "";
		$indicador_global->igl_nom->CellAttrs = array(); $indicador_global->igl_nom->ViewAttrs = array(); $indicador_global->igl_nom->EditAttrs = array();

		// igl_des
		$indicador_global->igl_des->CellCssStyle = ""; $indicador_global->igl_des->CellCssClass = "";
		$indicador_global->igl_des->CellAttrs = array(); $indicador_global->igl_des->ViewAttrs = array(); $indicador_global->igl_des->EditAttrs = array();

		// igl_def
		$indicador_global->igl_def->CellCssStyle = ""; $indicador_global->igl_def->CellCssClass = "";
		$indicador_global->igl_def->CellAttrs = array(); $indicador_global->igl_def->ViewAttrs = array(); $indicador_global->igl_def->EditAttrs = array();

		// igl_mca
		$indicador_global->igl_mca->CellCssStyle = ""; $indicador_global->igl_mca->CellCssClass = "";
		$indicador_global->igl_mca->CellAttrs = array(); $indicador_global->igl_mca->ViewAttrs = array(); $indicador_global->igl_mca->EditAttrs = array();

		// igl_mve
		$indicador_global->igl_mve->CellCssStyle = ""; $indicador_global->igl_mve->CellCssClass = "";
		$indicador_global->igl_mve->CellAttrs = array(); $indicador_global->igl_mve->ViewAttrs = array(); $indicador_global->igl_mve->EditAttrs = array();

		// igl_fue
		$indicador_global->igl_fue->CellCssStyle = ""; $indicador_global->igl_fue->CellCssClass = "";
		$indicador_global->igl_fue->CellAttrs = array(); $indicador_global->igl_fue->ViewAttrs = array(); $indicador_global->igl_fue->EditAttrs = array();

		// igl_tip
		$indicador_global->igl_tip->CellCssStyle = ""; $indicador_global->igl_tip->CellCssClass = "";
		$indicador_global->igl_tip->CellAttrs = array(); $indicador_global->igl_tip->ViewAttrs = array(); $indicador_global->igl_tip->EditAttrs = array();

		// igl_cal
		$indicador_global->igl_cal->CellCssStyle = ""; $indicador_global->igl_cal->CellCssClass = "";
		$indicador_global->igl_cal->CellAttrs = array(); $indicador_global->igl_cal->ViewAttrs = array(); $indicador_global->igl_cal->EditAttrs = array();

		// igl_ord
		$indicador_global->igl_ord->CellCssStyle = ""; $indicador_global->igl_ord->CellCssClass = "";
		$indicador_global->igl_ord->CellAttrs = array(); $indicador_global->igl_ord->ViewAttrs = array(); $indicador_global->igl_ord->EditAttrs = array();
		if ($indicador_global->RowType == EW_ROWTYPE_VIEW) { // View row

			// igl_cod
			$indicador_global->igl_cod->ViewValue = $indicador_global->igl_cod->CurrentValue;
			$indicador_global->igl_cod->CssStyle = "";
			$indicador_global->igl_cod->CssClass = "";
			$indicador_global->igl_cod->ViewCustomAttributes = "";

			// igl_uni_cod
			if (strval($indicador_global->igl_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($indicador_global->igl_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$indicador_global->igl_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$indicador_global->igl_uni_cod->ViewValue = $indicador_global->igl_uni_cod->CurrentValue;
				}
			} else {
				$indicador_global->igl_uni_cod->ViewValue = NULL;
			}
			$indicador_global->igl_uni_cod->CssStyle = "";
			$indicador_global->igl_uni_cod->CssClass = "";
			$indicador_global->igl_uni_cod->ViewCustomAttributes = "";

			// igl_nom
			$indicador_global->igl_nom->ViewValue = $indicador_global->igl_nom->CurrentValue;
			$indicador_global->igl_nom->CssStyle = "";
			$indicador_global->igl_nom->CssClass = "";
			$indicador_global->igl_nom->ViewCustomAttributes = "";

			// igl_des
			$indicador_global->igl_des->ViewValue = $indicador_global->igl_des->CurrentValue;
			$indicador_global->igl_des->CssStyle = "";
			$indicador_global->igl_des->CssClass = "";
			$indicador_global->igl_des->ViewCustomAttributes = "";

			// igl_def
			$indicador_global->igl_def->ViewValue = $indicador_global->igl_def->CurrentValue;
			$indicador_global->igl_def->CssStyle = "";
			$indicador_global->igl_def->CssClass = "";
			$indicador_global->igl_def->ViewCustomAttributes = "";

			// igl_mca
			$indicador_global->igl_mca->ViewValue = $indicador_global->igl_mca->CurrentValue;
			$indicador_global->igl_mca->CssStyle = "";
			$indicador_global->igl_mca->CssClass = "";
			$indicador_global->igl_mca->ViewCustomAttributes = "";

			// igl_mve
			$indicador_global->igl_mve->ViewValue = $indicador_global->igl_mve->CurrentValue;
			$indicador_global->igl_mve->CssStyle = "";
			$indicador_global->igl_mve->CssClass = "";
			$indicador_global->igl_mve->ViewCustomAttributes = "";

			// igl_fue
			$indicador_global->igl_fue->ViewValue = $indicador_global->igl_fue->CurrentValue;
			$indicador_global->igl_fue->CssStyle = "";
			$indicador_global->igl_fue->CssClass = "";
			$indicador_global->igl_fue->ViewCustomAttributes = "";

			// igl_tip
			if (strval($indicador_global->igl_tip->CurrentValue) <> "") {
				switch ($indicador_global->igl_tip->CurrentValue) {
					case "1":
						$indicador_global->igl_tip->ViewValue = "Acumulable";
						break;
					case "0":
						$indicador_global->igl_tip->ViewValue = "No acumulable";
						break;
					default:
						$indicador_global->igl_tip->ViewValue = $indicador_global->igl_tip->CurrentValue;
				}
			} else {
				$indicador_global->igl_tip->ViewValue = NULL;
			}
			$indicador_global->igl_tip->CssStyle = "";
			$indicador_global->igl_tip->CssClass = "";
			$indicador_global->igl_tip->ViewCustomAttributes = "";

			// igl_cal
			if (strval($indicador_global->igl_cal->CurrentValue) <> "") {
				switch ($indicador_global->igl_cal->CurrentValue) {
					case "MAX":
						$indicador_global->igl_cal->ViewValue = "Maximo";
						break;
					case "MIN":
						$indicador_global->igl_cal->ViewValue = "Minimo";
						break;
					case "AVG":
						$indicador_global->igl_cal->ViewValue = "Promedio";
						break;
					case "SUM":
						$indicador_global->igl_cal->ViewValue = "Suma";
						break;
					default:
						$indicador_global->igl_cal->ViewValue = $indicador_global->igl_cal->CurrentValue;
				}
			} else {
				$indicador_global->igl_cal->ViewValue = NULL;
			}
			$indicador_global->igl_cal->CssStyle = "";
			$indicador_global->igl_cal->CssClass = "";
			$indicador_global->igl_cal->ViewCustomAttributes = "";

			// igl_ord
			$indicador_global->igl_ord->ViewValue = $indicador_global->igl_ord->CurrentValue;
			$indicador_global->igl_ord->ViewValue = ew_FormatNumber($indicador_global->igl_ord->ViewValue, 0, -2, 0, -2);
			$indicador_global->igl_ord->CssStyle = "";
			$indicador_global->igl_ord->CssClass = "";
			$indicador_global->igl_ord->ViewCustomAttributes = "";

			// igl_cod
			$indicador_global->igl_cod->HrefValue = "";
			$indicador_global->igl_cod->TooltipValue = "";

			// igl_uni_cod
			$indicador_global->igl_uni_cod->HrefValue = "";
			$indicador_global->igl_uni_cod->TooltipValue = "";

			// igl_nom
			$indicador_global->igl_nom->HrefValue = "";
			$indicador_global->igl_nom->TooltipValue = "";

			// igl_des
			$indicador_global->igl_des->HrefValue = "";
			$indicador_global->igl_des->TooltipValue = "";

			// igl_def
			$indicador_global->igl_def->HrefValue = "";
			$indicador_global->igl_def->TooltipValue = "";

			// igl_mca
			$indicador_global->igl_mca->HrefValue = "";
			$indicador_global->igl_mca->TooltipValue = "";

			// igl_mve
			$indicador_global->igl_mve->HrefValue = "";
			$indicador_global->igl_mve->TooltipValue = "";

			// igl_fue
			$indicador_global->igl_fue->HrefValue = "";
			$indicador_global->igl_fue->TooltipValue = "";

			// igl_tip
			$indicador_global->igl_tip->HrefValue = "";
			$indicador_global->igl_tip->TooltipValue = "";

			// igl_cal
			$indicador_global->igl_cal->HrefValue = "";
			$indicador_global->igl_cal->TooltipValue = "";

			// igl_ord
			$indicador_global->igl_ord->HrefValue = "";
			$indicador_global->igl_ord->TooltipValue = "";
		} elseif ($indicador_global->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// igl_cod
			$indicador_global->igl_cod->EditCustomAttributes = "";
			$indicador_global->igl_cod->EditValue = $indicador_global->igl_cod->CurrentValue;
			$indicador_global->igl_cod->CssStyle = "";
			$indicador_global->igl_cod->CssClass = "";
			$indicador_global->igl_cod->ViewCustomAttributes = "";

			// igl_uni_cod
			$indicador_global->igl_uni_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `uni_cod`, `uni_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `unidad`";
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
			$indicador_global->igl_uni_cod->EditValue = $arwrk;

			// igl_nom
			$indicador_global->igl_nom->EditCustomAttributes = "";
			$indicador_global->igl_nom->EditValue = ew_HtmlEncode($indicador_global->igl_nom->CurrentValue);

			// igl_des
			$indicador_global->igl_des->EditCustomAttributes = "";
			$indicador_global->igl_des->EditValue = ew_HtmlEncode($indicador_global->igl_des->CurrentValue);

			// igl_def
			$indicador_global->igl_def->EditCustomAttributes = "";
			$indicador_global->igl_def->EditValue = ew_HtmlEncode($indicador_global->igl_def->CurrentValue);

			// igl_mca
			$indicador_global->igl_mca->EditCustomAttributes = "";
			$indicador_global->igl_mca->EditValue = ew_HtmlEncode($indicador_global->igl_mca->CurrentValue);

			// igl_mve
			$indicador_global->igl_mve->EditCustomAttributes = "";
			$indicador_global->igl_mve->EditValue = ew_HtmlEncode($indicador_global->igl_mve->CurrentValue);

			// igl_fue
			$indicador_global->igl_fue->EditCustomAttributes = "";
			$indicador_global->igl_fue->EditValue = ew_HtmlEncode($indicador_global->igl_fue->CurrentValue);

			// igl_tip
			$indicador_global->igl_tip->EditCustomAttributes = "";
			$arwrk = array();
			$arwrk[] = array("1", "Acumulable");
			$arwrk[] = array("0", "No acumulable");
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$indicador_global->igl_tip->EditValue = $arwrk;

			// igl_cal
			$indicador_global->igl_cal->EditCustomAttributes = "";
			$arwrk = array();
			$arwrk[] = array("MAX", "Maximo");
			$arwrk[] = array("MIN", "Minimo");
			$arwrk[] = array("AVG", "Promedio");
			$arwrk[] = array("SUM", "Suma");
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$indicador_global->igl_cal->EditValue = $arwrk;

			// igl_ord
			$indicador_global->igl_ord->EditCustomAttributes = "";
			$indicador_global->igl_ord->EditValue = ew_HtmlEncode($indicador_global->igl_ord->CurrentValue);

			// Edit refer script
			// igl_cod

			$indicador_global->igl_cod->HrefValue = "";

			// igl_uni_cod
			$indicador_global->igl_uni_cod->HrefValue = "";

			// igl_nom
			$indicador_global->igl_nom->HrefValue = "";

			// igl_des
			$indicador_global->igl_des->HrefValue = "";

			// igl_def
			$indicador_global->igl_def->HrefValue = "";

			// igl_mca
			$indicador_global->igl_mca->HrefValue = "";

			// igl_mve
			$indicador_global->igl_mve->HrefValue = "";

			// igl_fue
			$indicador_global->igl_fue->HrefValue = "";

			// igl_tip
			$indicador_global->igl_tip->HrefValue = "";

			// igl_cal
			$indicador_global->igl_cal->HrefValue = "";

			// igl_ord
			$indicador_global->igl_ord->HrefValue = "";
		}

		// Call Row Rendered event
		if ($indicador_global->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$indicador_global->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $indicador_global;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($indicador_global->igl_uni_cod->FormValue) && $indicador_global->igl_uni_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $indicador_global->igl_uni_cod->FldCaption();
		}
		if (!is_null($indicador_global->igl_nom->FormValue) && $indicador_global->igl_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $indicador_global->igl_nom->FldCaption();
		}
		if (!is_null($indicador_global->igl_des->FormValue) && $indicador_global->igl_des->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $indicador_global->igl_des->FldCaption();
		}
		if (!is_null($indicador_global->igl_def->FormValue) && $indicador_global->igl_def->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $indicador_global->igl_def->FldCaption();
		}
		if (!ew_CheckInteger($indicador_global->igl_ord->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $indicador_global->igl_ord->FldErrMsg();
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

	// Update record based on key values
	function EditRow() {
		global $conn, $Security, $Language, $indicador_global;
		$sFilter = $indicador_global->KeyFilter();
		$indicador_global->CurrentFilter = $sFilter;
		$sSql = $indicador_global->SQL();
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

			// igl_uni_cod
			$indicador_global->igl_uni_cod->SetDbValueDef($rsnew, $indicador_global->igl_uni_cod->CurrentValue, NULL, FALSE);

			// igl_nom
			$indicador_global->igl_nom->SetDbValueDef($rsnew, $indicador_global->igl_nom->CurrentValue, "", FALSE);

			// igl_des
			$indicador_global->igl_des->SetDbValueDef($rsnew, $indicador_global->igl_des->CurrentValue, "", FALSE);

			// igl_def
			$indicador_global->igl_def->SetDbValueDef($rsnew, $indicador_global->igl_def->CurrentValue, "", FALSE);

			// igl_mca
			$indicador_global->igl_mca->SetDbValueDef($rsnew, $indicador_global->igl_mca->CurrentValue, NULL, FALSE);

			// igl_mve
			$indicador_global->igl_mve->SetDbValueDef($rsnew, $indicador_global->igl_mve->CurrentValue, NULL, FALSE);

			// igl_fue
			$indicador_global->igl_fue->SetDbValueDef($rsnew, $indicador_global->igl_fue->CurrentValue, NULL, FALSE);

			// igl_tip
			$indicador_global->igl_tip->SetDbValueDef($rsnew, $indicador_global->igl_tip->CurrentValue, 0, FALSE);

			// igl_cal
			$indicador_global->igl_cal->SetDbValueDef($rsnew, $indicador_global->igl_cal->CurrentValue, NULL, FALSE);

			// igl_ord
			$indicador_global->igl_ord->SetDbValueDef($rsnew, $indicador_global->igl_ord->CurrentValue, 0, FALSE);

			// Call Row Updating event
			$bUpdateRow = $indicador_global->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($indicador_global->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($indicador_global->CancelMessage <> "") {
					$this->setMessage($indicador_global->CancelMessage);
					$indicador_global->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$indicador_global->Row_Updated($rsold, $rsnew);
		$rs->Close();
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
