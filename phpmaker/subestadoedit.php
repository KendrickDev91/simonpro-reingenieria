<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "subestadoinfo.php" ?>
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
$subestado_edit = new csubestado_edit();
$Page =& $subestado_edit;

// Page init
$subestado_edit->Page_Init();

// Page main
$subestado_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var subestado_edit = new ew_Page("subestado_edit");

// page properties
subestado_edit.PageID = "edit"; // page ID
subestado_edit.FormID = "fsubestadoedit"; // form ID
var EW_PAGE_ID = subestado_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
subestado_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_sub_sta"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($subestado->sub_sta->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_sub_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($subestado->sub_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
subestado_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
subestado_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
subestado_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $subestado->TableCaption() ?><br><br>
<a href="<?php echo $subestado->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$subestado_edit->ShowMessage();
?>
<form name="fsubestadoedit" id="fsubestadoedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return subestado_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="subestado">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($subestado->sub_cod->Visible) { // sub_cod ?>
	<tr<?php echo $subestado->sub_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $subestado->sub_cod->FldCaption() ?></td>
		<td<?php echo $subestado->sub_cod->CellAttributes() ?>><span id="el_sub_cod">
<div<?php echo $subestado->sub_cod->ViewAttributes() ?>><?php echo $subestado->sub_cod->EditValue ?></div><input type="hidden" name="x_sub_cod" id="x_sub_cod" value="<?php echo ew_HtmlEncode($subestado->sub_cod->CurrentValue) ?>">
</span><?php echo $subestado->sub_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($subestado->sub_sta->Visible) { // sub_sta ?>
	<tr<?php echo $subestado->sub_sta->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $subestado->sub_sta->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $subestado->sub_sta->CellAttributes() ?>><span id="el_sub_sta">
<select id="x_sub_sta" name="x_sub_sta" title="<?php echo $subestado->sub_sta->FldTitle() ?>"<?php echo $subestado->sub_sta->EditAttributes() ?>>
<?php
if (is_array($subestado->sub_sta->EditValue)) {
	$arwrk = $subestado->sub_sta->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($subestado->sub_sta->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $subestado->sub_sta->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($subestado->sub_nom->Visible) { // sub_nom ?>
	<tr<?php echo $subestado->sub_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $subestado->sub_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $subestado->sub_nom->CellAttributes() ?>><span id="el_sub_nom">
<input type="text" name="x_sub_nom" id="x_sub_nom" title="<?php echo $subestado->sub_nom->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $subestado->sub_nom->EditValue ?>"<?php echo $subestado->sub_nom->EditAttributes() ?>>
</span><?php echo $subestado->sub_nom->CustomMsg ?></td>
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
$subestado_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class csubestado_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'subestado';

	// Page object name
	var $PageObjName = 'subestado_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $subestado;
		if ($subestado->UseTokenInUrl) $PageUrl .= "t=" . $subestado->TableVar . "&"; // Add page token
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
		global $objForm, $subestado;
		if ($subestado->UseTokenInUrl) {
			if ($objForm)
				return ($subestado->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($subestado->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function csubestado_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (subestado)
		$GLOBALS["subestado"] = new csubestado();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'subestado', TRUE);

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
		global $subestado;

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
		global $objForm, $Language, $gsFormError, $subestado;

		// Load key from QueryString
		if (@$_GET["sub_cod"] <> "")
			$subestado->sub_cod->setQueryStringValue($_GET["sub_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$subestado->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$subestado->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$subestado->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$subestado->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($subestado->sub_cod->CurrentValue == "")
			$this->Page_Terminate("subestadolist.php"); // Invalid key, return to list
		switch ($subestado->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("subestadolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$subestado->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $subestado->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$subestado->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$subestado->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $subestado;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $subestado;
		$subestado->sub_cod->setFormValue($objForm->GetValue("x_sub_cod"));
		$subestado->sub_sta->setFormValue($objForm->GetValue("x_sub_sta"));
		$subestado->sub_nom->setFormValue($objForm->GetValue("x_sub_nom"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $subestado;
		$this->LoadRow();
		$subestado->sub_cod->CurrentValue = $subestado->sub_cod->FormValue;
		$subestado->sub_sta->CurrentValue = $subestado->sub_sta->FormValue;
		$subestado->sub_nom->CurrentValue = $subestado->sub_nom->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $subestado;
		$sFilter = $subestado->KeyFilter();

		// Call Row Selecting event
		$subestado->Row_Selecting($sFilter);

		// Load SQL based on filter
		$subestado->CurrentFilter = $sFilter;
		$sSql = $subestado->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$subestado->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $subestado;
		$subestado->sub_cod->setDbValue($rs->fields('sub_cod'));
		$subestado->sub_sta->setDbValue($rs->fields('sub_sta'));
		$subestado->sub_nom->setDbValue($rs->fields('sub_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $subestado;

		// Initialize URLs
		// Call Row_Rendering event

		$subestado->Row_Rendering();

		// Common render codes for all row types
		// sub_cod

		$subestado->sub_cod->CellCssStyle = ""; $subestado->sub_cod->CellCssClass = "";
		$subestado->sub_cod->CellAttrs = array(); $subestado->sub_cod->ViewAttrs = array(); $subestado->sub_cod->EditAttrs = array();

		// sub_sta
		$subestado->sub_sta->CellCssStyle = ""; $subestado->sub_sta->CellCssClass = "";
		$subestado->sub_sta->CellAttrs = array(); $subestado->sub_sta->ViewAttrs = array(); $subestado->sub_sta->EditAttrs = array();

		// sub_nom
		$subestado->sub_nom->CellCssStyle = ""; $subestado->sub_nom->CellCssClass = "";
		$subestado->sub_nom->CellAttrs = array(); $subestado->sub_nom->ViewAttrs = array(); $subestado->sub_nom->EditAttrs = array();
		if ($subestado->RowType == EW_ROWTYPE_VIEW) { // View row

			// sub_cod
			$subestado->sub_cod->ViewValue = $subestado->sub_cod->CurrentValue;
			$subestado->sub_cod->CssStyle = "";
			$subestado->sub_cod->CssClass = "";
			$subestado->sub_cod->ViewCustomAttributes = "";

			// sub_sta
			if (strval($subestado->sub_sta->CurrentValue) <> "") {
				switch ($subestado->sub_sta->CurrentValue) {
					case "-1":
						$subestado->sub_sta->ViewValue = "En proceso";
						break;
					case "1":
						$subestado->sub_sta->ViewValue = "Vigente";
						break;
					case "0":
						$subestado->sub_sta->ViewValue = "Concluido";
						break;
					default:
						$subestado->sub_sta->ViewValue = $subestado->sub_sta->CurrentValue;
				}
			} else {
				$subestado->sub_sta->ViewValue = NULL;
			}
			$subestado->sub_sta->CssStyle = "";
			$subestado->sub_sta->CssClass = "";
			$subestado->sub_sta->ViewCustomAttributes = "";

			// sub_nom
			$subestado->sub_nom->ViewValue = $subestado->sub_nom->CurrentValue;
			$subestado->sub_nom->CssStyle = "";
			$subestado->sub_nom->CssClass = "";
			$subestado->sub_nom->ViewCustomAttributes = "";

			// sub_cod
			$subestado->sub_cod->HrefValue = "";
			$subestado->sub_cod->TooltipValue = "";

			// sub_sta
			$subestado->sub_sta->HrefValue = "";
			$subestado->sub_sta->TooltipValue = "";

			// sub_nom
			$subestado->sub_nom->HrefValue = "";
			$subestado->sub_nom->TooltipValue = "";
		} elseif ($subestado->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// sub_cod
			$subestado->sub_cod->EditCustomAttributes = "";
			$subestado->sub_cod->EditValue = $subestado->sub_cod->CurrentValue;
			$subestado->sub_cod->CssStyle = "";
			$subestado->sub_cod->CssClass = "";
			$subestado->sub_cod->ViewCustomAttributes = "";

			// sub_sta
			$subestado->sub_sta->EditCustomAttributes = "";
			$arwrk = array();
			$arwrk[] = array("-1", "En proceso");
			$arwrk[] = array("1", "Vigente");
			$arwrk[] = array("0", "Concluido");
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$subestado->sub_sta->EditValue = $arwrk;

			// sub_nom
			$subestado->sub_nom->EditCustomAttributes = "";
			$subestado->sub_nom->EditValue = ew_HtmlEncode($subestado->sub_nom->CurrentValue);

			// Edit refer script
			// sub_cod

			$subestado->sub_cod->HrefValue = "";

			// sub_sta
			$subestado->sub_sta->HrefValue = "";

			// sub_nom
			$subestado->sub_nom->HrefValue = "";
		}

		// Call Row Rendered event
		if ($subestado->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$subestado->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $subestado;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($subestado->sub_sta->FormValue) && $subestado->sub_sta->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $subestado->sub_sta->FldCaption();
		}
		if (!is_null($subestado->sub_nom->FormValue) && $subestado->sub_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $subestado->sub_nom->FldCaption();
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
		global $conn, $Security, $Language, $subestado;
		$sFilter = $subestado->KeyFilter();
		$subestado->CurrentFilter = $sFilter;
		$sSql = $subestado->SQL();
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

			// sub_sta
			$subestado->sub_sta->SetDbValueDef($rsnew, $subestado->sub_sta->CurrentValue, 0, FALSE);

			// sub_nom
			$subestado->sub_nom->SetDbValueDef($rsnew, $subestado->sub_nom->CurrentValue, "", FALSE);

			// Call Row Updating event
			$bUpdateRow = $subestado->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($subestado->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($subestado->CancelMessage <> "") {
					$this->setMessage($subestado->CancelMessage);
					$subestado->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$subestado->Row_Updated($rsold, $rsnew);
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
