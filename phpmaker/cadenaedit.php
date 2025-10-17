<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "cadenainfo.php" ?>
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
$cadena_edit = new ccadena_edit();
$Page =& $cadena_edit;

// Page init
$cadena_edit->Page_Init();

// Page main
$cadena_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var cadena_edit = new ew_Page("cadena_edit");

// page properties
cadena_edit.PageID = "edit"; // page ID
cadena_edit.FormID = "fcadenaedit"; // form ID
var EW_PAGE_ID = cadena_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
cadena_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_cd_pgr_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($cadena->cd_pgr_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_cad_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($cadena->cad_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
cadena_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
cadena_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
cadena_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $cadena->TableCaption() ?><br><br>
<a href="<?php echo $cadena->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$cadena_edit->ShowMessage();
?>
<form name="fcadenaedit" id="fcadenaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return cadena_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="cadena">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($cadena->cad_cod->Visible) { // cad_cod ?>
	<tr<?php echo $cadena->cad_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $cadena->cad_cod->FldCaption() ?></td>
		<td<?php echo $cadena->cad_cod->CellAttributes() ?>><span id="el_cad_cod">
<div<?php echo $cadena->cad_cod->ViewAttributes() ?>><?php echo $cadena->cad_cod->EditValue ?></div><input type="hidden" name="x_cad_cod" id="x_cad_cod" value="<?php echo ew_HtmlEncode($cadena->cad_cod->CurrentValue) ?>">
</span><?php echo $cadena->cad_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($cadena->cd_pgr_cod->Visible) { // cd_pgr_cod ?>
	<tr<?php echo $cadena->cd_pgr_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $cadena->cd_pgr_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $cadena->cd_pgr_cod->CellAttributes() ?>><span id="el_cd_pgr_cod">
<select id="x_cd_pgr_cod" name="x_cd_pgr_cod" title="<?php echo $cadena->cd_pgr_cod->FldTitle() ?>"<?php echo $cadena->cd_pgr_cod->EditAttributes() ?>>
<?php
if (is_array($cadena->cd_pgr_cod->EditValue)) {
	$arwrk = $cadena->cd_pgr_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($cadena->cd_pgr_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $cadena->cd_pgr_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($cadena->cad_nom->Visible) { // cad_nom ?>
	<tr<?php echo $cadena->cad_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $cadena->cad_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $cadena->cad_nom->CellAttributes() ?>><span id="el_cad_nom">
<input type="text" name="x_cad_nom" id="x_cad_nom" title="<?php echo $cadena->cad_nom->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $cadena->cad_nom->EditValue ?>"<?php echo $cadena->cad_nom->EditAttributes() ?>>
</span><?php echo $cadena->cad_nom->CustomMsg ?></td>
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
$cadena_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class ccadena_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'cadena';

	// Page object name
	var $PageObjName = 'cadena_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $cadena;
		if ($cadena->UseTokenInUrl) $PageUrl .= "t=" . $cadena->TableVar . "&"; // Add page token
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
		global $objForm, $cadena;
		if ($cadena->UseTokenInUrl) {
			if ($objForm)
				return ($cadena->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($cadena->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccadena_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (cadena)
		$GLOBALS["cadena"] = new ccadena();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'cadena', TRUE);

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
		global $cadena;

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
		global $objForm, $Language, $gsFormError, $cadena;

		// Load key from QueryString
		if (@$_GET["cad_cod"] <> "")
			$cadena->cad_cod->setQueryStringValue($_GET["cad_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$cadena->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$cadena->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$cadena->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$cadena->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($cadena->cad_cod->CurrentValue == "")
			$this->Page_Terminate("cadenalist.php"); // Invalid key, return to list
		switch ($cadena->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("cadenalist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$cadena->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $cadena->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$cadena->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$cadena->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $cadena;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $cadena;
		$cadena->cad_cod->setFormValue($objForm->GetValue("x_cad_cod"));
		$cadena->cd_pgr_cod->setFormValue($objForm->GetValue("x_cd_pgr_cod"));
		$cadena->cad_nom->setFormValue($objForm->GetValue("x_cad_nom"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $cadena;
		$this->LoadRow();
		$cadena->cad_cod->CurrentValue = $cadena->cad_cod->FormValue;
		$cadena->cd_pgr_cod->CurrentValue = $cadena->cd_pgr_cod->FormValue;
		$cadena->cad_nom->CurrentValue = $cadena->cad_nom->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $cadena;
		$sFilter = $cadena->KeyFilter();

		// Call Row Selecting event
		$cadena->Row_Selecting($sFilter);

		// Load SQL based on filter
		$cadena->CurrentFilter = $sFilter;
		$sSql = $cadena->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$cadena->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $cadena;
		$cadena->cad_cod->setDbValue($rs->fields('cad_cod'));
		$cadena->cd_pgr_cod->setDbValue($rs->fields('cd_pgr_cod'));
		$cadena->cad_nom->setDbValue($rs->fields('cad_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $cadena;

		// Initialize URLs
		// Call Row_Rendering event

		$cadena->Row_Rendering();

		// Common render codes for all row types
		// cad_cod

		$cadena->cad_cod->CellCssStyle = ""; $cadena->cad_cod->CellCssClass = "";
		$cadena->cad_cod->CellAttrs = array(); $cadena->cad_cod->ViewAttrs = array(); $cadena->cad_cod->EditAttrs = array();

		// cd_pgr_cod
		$cadena->cd_pgr_cod->CellCssStyle = ""; $cadena->cd_pgr_cod->CellCssClass = "";
		$cadena->cd_pgr_cod->CellAttrs = array(); $cadena->cd_pgr_cod->ViewAttrs = array(); $cadena->cd_pgr_cod->EditAttrs = array();

		// cad_nom
		$cadena->cad_nom->CellCssStyle = ""; $cadena->cad_nom->CellCssClass = "";
		$cadena->cad_nom->CellAttrs = array(); $cadena->cad_nom->ViewAttrs = array(); $cadena->cad_nom->EditAttrs = array();
		if ($cadena->RowType == EW_ROWTYPE_VIEW) { // View row

			// cad_cod
			$cadena->cad_cod->ViewValue = $cadena->cad_cod->CurrentValue;
			$cadena->cad_cod->CssStyle = "";
			$cadena->cad_cod->CssClass = "";
			$cadena->cad_cod->ViewCustomAttributes = "";

			// cd_pgr_cod
			if (strval($cadena->cd_pgr_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pgr_cod` = " . ew_AdjustSql($cadena->cd_pgr_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pgr_nom` FROM `programa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$cadena->cd_pgr_cod->ViewValue = $rswrk->fields('pgr_nom');
					$rswrk->Close();
				} else {
					$cadena->cd_pgr_cod->ViewValue = $cadena->cd_pgr_cod->CurrentValue;
				}
			} else {
				$cadena->cd_pgr_cod->ViewValue = NULL;
			}
			$cadena->cd_pgr_cod->CssStyle = "";
			$cadena->cd_pgr_cod->CssClass = "";
			$cadena->cd_pgr_cod->ViewCustomAttributes = "";

			// cad_nom
			$cadena->cad_nom->ViewValue = $cadena->cad_nom->CurrentValue;
			$cadena->cad_nom->CssStyle = "";
			$cadena->cad_nom->CssClass = "";
			$cadena->cad_nom->ViewCustomAttributes = "";

			// cad_cod
			$cadena->cad_cod->HrefValue = "";
			$cadena->cad_cod->TooltipValue = "";

			// cd_pgr_cod
			$cadena->cd_pgr_cod->HrefValue = "";
			$cadena->cd_pgr_cod->TooltipValue = "";

			// cad_nom
			$cadena->cad_nom->HrefValue = "";
			$cadena->cad_nom->TooltipValue = "";
		} elseif ($cadena->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// cad_cod
			$cadena->cad_cod->EditCustomAttributes = "";
			$cadena->cad_cod->EditValue = $cadena->cad_cod->CurrentValue;
			$cadena->cad_cod->CssStyle = "";
			$cadena->cad_cod->CssClass = "";
			$cadena->cad_cod->ViewCustomAttributes = "";

			// cd_pgr_cod
			$cadena->cd_pgr_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `pgr_cod`, `pgr_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `programa`";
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
			$cadena->cd_pgr_cod->EditValue = $arwrk;

			// cad_nom
			$cadena->cad_nom->EditCustomAttributes = "";
			$cadena->cad_nom->EditValue = ew_HtmlEncode($cadena->cad_nom->CurrentValue);

			// Edit refer script
			// cad_cod

			$cadena->cad_cod->HrefValue = "";

			// cd_pgr_cod
			$cadena->cd_pgr_cod->HrefValue = "";

			// cad_nom
			$cadena->cad_nom->HrefValue = "";
		}

		// Call Row Rendered event
		if ($cadena->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$cadena->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $cadena;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($cadena->cd_pgr_cod->FormValue) && $cadena->cd_pgr_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $cadena->cd_pgr_cod->FldCaption();
		}
		if (!is_null($cadena->cad_nom->FormValue) && $cadena->cad_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $cadena->cad_nom->FldCaption();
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
		global $conn, $Security, $Language, $cadena;
		$sFilter = $cadena->KeyFilter();
		$cadena->CurrentFilter = $sFilter;
		$sSql = $cadena->SQL();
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

			// cd_pgr_cod
			$cadena->cd_pgr_cod->SetDbValueDef($rsnew, $cadena->cd_pgr_cod->CurrentValue, 0, FALSE);

			// cad_nom
			$cadena->cad_nom->SetDbValueDef($rsnew, $cadena->cad_nom->CurrentValue, "", FALSE);

			// Call Row Updating event
			$bUpdateRow = $cadena->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($cadena->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($cadena->CancelMessage <> "") {
					$this->setMessage($cadena->CancelMessage);
					$cadena->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$cadena->Row_Updated($rsold, $rsnew);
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
