<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proyecto_tipoinfo.php" ?>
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
$proyecto_tipo_edit = new cproyecto_tipo_edit();
$Page =& $proyecto_tipo_edit;

// Page init
$proyecto_tipo_edit->Page_Init();

// Page main
$proyecto_tipo_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var proyecto_tipo_edit = new ew_Page("proyecto_tipo_edit");

// page properties
proyecto_tipo_edit.PageID = "edit"; // page ID
proyecto_tipo_edit.FormID = "fproyecto_tipoedit"; // form ID
var EW_PAGE_ID = proyecto_tipo_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
proyecto_tipo_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_pti_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($proyecto_tipo->pti_nom->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_pti_cmp_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($proyecto_tipo->pti_cmp_cod->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
proyecto_tipo_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proyecto_tipo_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proyecto_tipo_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proyecto_tipo->TableCaption() ?><br><br>
<a href="<?php echo $proyecto_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proyecto_tipo_edit->ShowMessage();
?>
<form name="fproyecto_tipoedit" id="fproyecto_tipoedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return proyecto_tipo_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="proyecto_tipo">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($proyecto_tipo->pti_cod->Visible) { // pti_cod ?>
	<tr<?php echo $proyecto_tipo->pti_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_tipo->pti_cod->FldCaption() ?></td>
		<td<?php echo $proyecto_tipo->pti_cod->CellAttributes() ?>><span id="el_pti_cod">
<div<?php echo $proyecto_tipo->pti_cod->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_cod->EditValue ?></div><input type="hidden" name="x_pti_cod" id="x_pti_cod" value="<?php echo ew_HtmlEncode($proyecto_tipo->pti_cod->CurrentValue) ?>">
</span><?php echo $proyecto_tipo->pti_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proyecto_tipo->pti_nom->Visible) { // pti_nom ?>
	<tr<?php echo $proyecto_tipo->pti_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_tipo->pti_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $proyecto_tipo->pti_nom->CellAttributes() ?>><span id="el_pti_nom">
<input type="text" name="x_pti_nom" id="x_pti_nom" title="<?php echo $proyecto_tipo->pti_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $proyecto_tipo->pti_nom->EditValue ?>"<?php echo $proyecto_tipo->pti_nom->EditAttributes() ?>>
</span><?php echo $proyecto_tipo->pti_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proyecto_tipo->pti_cmp_cod->Visible) { // pti_cmp_cod ?>
	<tr<?php echo $proyecto_tipo->pti_cmp_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_tipo->pti_cmp_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $proyecto_tipo->pti_cmp_cod->CellAttributes() ?>><span id="el_pti_cmp_cod">
<select id="x_pti_cmp_cod" name="x_pti_cmp_cod" title="<?php echo $proyecto_tipo->pti_cmp_cod->FldTitle() ?>"<?php echo $proyecto_tipo->pti_cmp_cod->EditAttributes() ?>>
<?php
if (is_array($proyecto_tipo->pti_cmp_cod->EditValue)) {
	$arwrk = $proyecto_tipo->pti_cmp_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($proyecto_tipo->pti_cmp_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $proyecto_tipo->pti_cmp_cod->CustomMsg ?></td>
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
$proyecto_tipo_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cproyecto_tipo_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'proyecto_tipo';

	// Page object name
	var $PageObjName = 'proyecto_tipo_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proyecto_tipo;
		if ($proyecto_tipo->UseTokenInUrl) $PageUrl .= "t=" . $proyecto_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $proyecto_tipo;
		if ($proyecto_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($proyecto_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proyecto_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproyecto_tipo_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proyecto_tipo)
		$GLOBALS["proyecto_tipo"] = new cproyecto_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proyecto_tipo', TRUE);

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
		global $proyecto_tipo;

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
		global $objForm, $Language, $gsFormError, $proyecto_tipo;

		// Load key from QueryString
		if (@$_GET["pti_cod"] <> "")
			$proyecto_tipo->pti_cod->setQueryStringValue($_GET["pti_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$proyecto_tipo->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$proyecto_tipo->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$proyecto_tipo->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$proyecto_tipo->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($proyecto_tipo->pti_cod->CurrentValue == "")
			$this->Page_Terminate("proyecto_tipolist.php"); // Invalid key, return to list
		switch ($proyecto_tipo->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("proyecto_tipolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$proyecto_tipo->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $proyecto_tipo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$proyecto_tipo->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$proyecto_tipo->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $proyecto_tipo;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $proyecto_tipo;
		$proyecto_tipo->pti_cod->setFormValue($objForm->GetValue("x_pti_cod"));
		$proyecto_tipo->pti_nom->setFormValue($objForm->GetValue("x_pti_nom"));
		$proyecto_tipo->pti_cmp_cod->setFormValue($objForm->GetValue("x_pti_cmp_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $proyecto_tipo;
		$this->LoadRow();
		$proyecto_tipo->pti_cod->CurrentValue = $proyecto_tipo->pti_cod->FormValue;
		$proyecto_tipo->pti_nom->CurrentValue = $proyecto_tipo->pti_nom->FormValue;
		$proyecto_tipo->pti_cmp_cod->CurrentValue = $proyecto_tipo->pti_cmp_cod->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proyecto_tipo;
		$sFilter = $proyecto_tipo->KeyFilter();

		// Call Row Selecting event
		$proyecto_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proyecto_tipo->CurrentFilter = $sFilter;
		$sSql = $proyecto_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proyecto_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proyecto_tipo;
		$proyecto_tipo->pti_cod->setDbValue($rs->fields('pti_cod'));
		$proyecto_tipo->pti_nom->setDbValue($rs->fields('pti_nom'));
		$proyecto_tipo->pti_cmp_cod->setDbValue($rs->fields('pti_cmp_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proyecto_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$proyecto_tipo->Row_Rendering();

		// Common render codes for all row types
		// pti_cod

		$proyecto_tipo->pti_cod->CellCssStyle = ""; $proyecto_tipo->pti_cod->CellCssClass = "";
		$proyecto_tipo->pti_cod->CellAttrs = array(); $proyecto_tipo->pti_cod->ViewAttrs = array(); $proyecto_tipo->pti_cod->EditAttrs = array();

		// pti_nom
		$proyecto_tipo->pti_nom->CellCssStyle = ""; $proyecto_tipo->pti_nom->CellCssClass = "";
		$proyecto_tipo->pti_nom->CellAttrs = array(); $proyecto_tipo->pti_nom->ViewAttrs = array(); $proyecto_tipo->pti_nom->EditAttrs = array();

		// pti_cmp_cod
		$proyecto_tipo->pti_cmp_cod->CellCssStyle = ""; $proyecto_tipo->pti_cmp_cod->CellCssClass = "";
		$proyecto_tipo->pti_cmp_cod->CellAttrs = array(); $proyecto_tipo->pti_cmp_cod->ViewAttrs = array(); $proyecto_tipo->pti_cmp_cod->EditAttrs = array();
		if ($proyecto_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// pti_cod
			$proyecto_tipo->pti_cod->ViewValue = $proyecto_tipo->pti_cod->CurrentValue;
			$proyecto_tipo->pti_cod->CssStyle = "";
			$proyecto_tipo->pti_cod->CssClass = "";
			$proyecto_tipo->pti_cod->ViewCustomAttributes = "";

			// pti_nom
			$proyecto_tipo->pti_nom->ViewValue = $proyecto_tipo->pti_nom->CurrentValue;
			$proyecto_tipo->pti_nom->CssStyle = "";
			$proyecto_tipo->pti_nom->CssClass = "";
			$proyecto_tipo->pti_nom->ViewCustomAttributes = "";

			// pti_cmp_cod
			if (strval($proyecto_tipo->pti_cmp_cod->CurrentValue) <> "") {
				$sFilterWrk = "`cmp_cod` = " . ew_AdjustSql($proyecto_tipo->pti_cmp_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `cmp_nom` FROM `componente`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$proyecto_tipo->pti_cmp_cod->ViewValue = $rswrk->fields('cmp_nom');
					$rswrk->Close();
				} else {
					$proyecto_tipo->pti_cmp_cod->ViewValue = $proyecto_tipo->pti_cmp_cod->CurrentValue;
				}
			} else {
				$proyecto_tipo->pti_cmp_cod->ViewValue = NULL;
			}
			$proyecto_tipo->pti_cmp_cod->CssStyle = "";
			$proyecto_tipo->pti_cmp_cod->CssClass = "";
			$proyecto_tipo->pti_cmp_cod->ViewCustomAttributes = "";

			// pti_cod
			$proyecto_tipo->pti_cod->HrefValue = "";
			$proyecto_tipo->pti_cod->TooltipValue = "";

			// pti_nom
			$proyecto_tipo->pti_nom->HrefValue = "";
			$proyecto_tipo->pti_nom->TooltipValue = "";

			// pti_cmp_cod
			$proyecto_tipo->pti_cmp_cod->HrefValue = "";
			$proyecto_tipo->pti_cmp_cod->TooltipValue = "";
		} elseif ($proyecto_tipo->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// pti_cod
			$proyecto_tipo->pti_cod->EditCustomAttributes = "";
			$proyecto_tipo->pti_cod->EditValue = $proyecto_tipo->pti_cod->CurrentValue;
			$proyecto_tipo->pti_cod->CssStyle = "";
			$proyecto_tipo->pti_cod->CssClass = "";
			$proyecto_tipo->pti_cod->ViewCustomAttributes = "";

			// pti_nom
			$proyecto_tipo->pti_nom->EditCustomAttributes = "";
			$proyecto_tipo->pti_nom->EditValue = ew_HtmlEncode($proyecto_tipo->pti_nom->CurrentValue);

			// pti_cmp_cod
			$proyecto_tipo->pti_cmp_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `cmp_cod`, `cmp_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `componente`";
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
			$proyecto_tipo->pti_cmp_cod->EditValue = $arwrk;

			// Edit refer script
			// pti_cod

			$proyecto_tipo->pti_cod->HrefValue = "";

			// pti_nom
			$proyecto_tipo->pti_nom->HrefValue = "";

			// pti_cmp_cod
			$proyecto_tipo->pti_cmp_cod->HrefValue = "";
		}

		// Call Row Rendered event
		if ($proyecto_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proyecto_tipo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $proyecto_tipo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($proyecto_tipo->pti_nom->FormValue) && $proyecto_tipo->pti_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $proyecto_tipo->pti_nom->FldCaption();
		}
		if (!is_null($proyecto_tipo->pti_cmp_cod->FormValue) && $proyecto_tipo->pti_cmp_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $proyecto_tipo->pti_cmp_cod->FldCaption();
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
		global $conn, $Security, $Language, $proyecto_tipo;
		$sFilter = $proyecto_tipo->KeyFilter();
		$proyecto_tipo->CurrentFilter = $sFilter;
		$sSql = $proyecto_tipo->SQL();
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

			// pti_nom
			$proyecto_tipo->pti_nom->SetDbValueDef($rsnew, $proyecto_tipo->pti_nom->CurrentValue, "", FALSE);

			// pti_cmp_cod
			$proyecto_tipo->pti_cmp_cod->SetDbValueDef($rsnew, $proyecto_tipo->pti_cmp_cod->CurrentValue, 0, FALSE);

			// Call Row Updating event
			$bUpdateRow = $proyecto_tipo->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($proyecto_tipo->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($proyecto_tipo->CancelMessage <> "") {
					$this->setMessage($proyecto_tipo->CancelMessage);
					$proyecto_tipo->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$proyecto_tipo->Row_Updated($rsold, $rsnew);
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
