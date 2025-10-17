<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "etapa_requisitosinfo.php" ?>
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
$etapa_requisitos_edit = new cetapa_requisitos_edit();
$Page =& $etapa_requisitos_edit;

// Page init
$etapa_requisitos_edit->Page_Init();

// Page main
$etapa_requisitos_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var etapa_requisitos_edit = new ew_Page("etapa_requisitos_edit");

// page properties
etapa_requisitos_edit.PageID = "edit"; // page ID
etapa_requisitos_edit.FormID = "fetapa_requisitosedit"; // form ID
var EW_PAGE_ID = etapa_requisitos_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
etapa_requisitos_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_etr_pet_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($etapa_requisitos->etr_pet_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_etr_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($etapa_requisitos->etr_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
etapa_requisitos_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
etapa_requisitos_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
etapa_requisitos_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $etapa_requisitos->TableCaption() ?><br><br>
<a href="<?php echo $etapa_requisitos->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$etapa_requisitos_edit->ShowMessage();
?>
<form name="fetapa_requisitosedit" id="fetapa_requisitosedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return etapa_requisitos_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="etapa_requisitos">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($etapa_requisitos->etr_cod->Visible) { // etr_cod ?>
	<tr<?php echo $etapa_requisitos->etr_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_cod->FldCaption() ?></td>
		<td<?php echo $etapa_requisitos->etr_cod->CellAttributes() ?>><span id="el_etr_cod">
<div<?php echo $etapa_requisitos->etr_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_cod->EditValue ?></div><input type="hidden" name="x_etr_cod" id="x_etr_cod" value="<?php echo ew_HtmlEncode($etapa_requisitos->etr_cod->CurrentValue) ?>">
</span><?php echo $etapa_requisitos->etr_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($etapa_requisitos->etr_pet_cod->Visible) { // etr_pet_cod ?>
	<tr<?php echo $etapa_requisitos->etr_pet_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_pet_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $etapa_requisitos->etr_pet_cod->CellAttributes() ?>><span id="el_etr_pet_cod">
<select id="x_etr_pet_cod" name="x_etr_pet_cod" title="<?php echo $etapa_requisitos->etr_pet_cod->FldTitle() ?>"<?php echo $etapa_requisitos->etr_pet_cod->EditAttributes() ?>>
<?php
if (is_array($etapa_requisitos->etr_pet_cod->EditValue)) {
	$arwrk = $etapa_requisitos->etr_pet_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($etapa_requisitos->etr_pet_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $etapa_requisitos->etr_pet_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($etapa_requisitos->etr_nom->Visible) { // etr_nom ?>
	<tr<?php echo $etapa_requisitos->etr_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $etapa_requisitos->etr_nom->CellAttributes() ?>><span id="el_etr_nom">
<input type="text" name="x_etr_nom" id="x_etr_nom" title="<?php echo $etapa_requisitos->etr_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $etapa_requisitos->etr_nom->EditValue ?>"<?php echo $etapa_requisitos->etr_nom->EditAttributes() ?>>
</span><?php echo $etapa_requisitos->etr_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($etapa_requisitos->etr_obs->Visible) { // etr_obs ?>
	<tr<?php echo $etapa_requisitos->etr_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_obs->FldCaption() ?></td>
		<td<?php echo $etapa_requisitos->etr_obs->CellAttributes() ?>><span id="el_etr_obs">
<textarea name="x_etr_obs" id="x_etr_obs" title="<?php echo $etapa_requisitos->etr_obs->FldTitle() ?>" cols="35" rows="4"<?php echo $etapa_requisitos->etr_obs->EditAttributes() ?>><?php echo $etapa_requisitos->etr_obs->EditValue ?></textarea>
</span><?php echo $etapa_requisitos->etr_obs->CustomMsg ?></td>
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
$etapa_requisitos_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cetapa_requisitos_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'etapa_requisitos';

	// Page object name
	var $PageObjName = 'etapa_requisitos_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) $PageUrl .= "t=" . $etapa_requisitos->TableVar . "&"; // Add page token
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
		global $objForm, $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) {
			if ($objForm)
				return ($etapa_requisitos->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($etapa_requisitos->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cetapa_requisitos_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (etapa_requisitos)
		$GLOBALS["etapa_requisitos"] = new cetapa_requisitos();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'etapa_requisitos', TRUE);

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
		global $etapa_requisitos;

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
		global $objForm, $Language, $gsFormError, $etapa_requisitos;

		// Load key from QueryString
		if (@$_GET["etr_cod"] <> "")
			$etapa_requisitos->etr_cod->setQueryStringValue($_GET["etr_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$etapa_requisitos->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$etapa_requisitos->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$etapa_requisitos->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$etapa_requisitos->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($etapa_requisitos->etr_cod->CurrentValue == "")
			$this->Page_Terminate("etapa_requisitoslist.php"); // Invalid key, return to list
		switch ($etapa_requisitos->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("etapa_requisitoslist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$etapa_requisitos->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $etapa_requisitos->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$etapa_requisitos->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$etapa_requisitos->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $etapa_requisitos;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $etapa_requisitos;
		$etapa_requisitos->etr_cod->setFormValue($objForm->GetValue("x_etr_cod"));
		$etapa_requisitos->etr_pet_cod->setFormValue($objForm->GetValue("x_etr_pet_cod"));
		$etapa_requisitos->etr_nom->setFormValue($objForm->GetValue("x_etr_nom"));
		$etapa_requisitos->etr_obs->setFormValue($objForm->GetValue("x_etr_obs"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $etapa_requisitos;
		$this->LoadRow();
		$etapa_requisitos->etr_cod->CurrentValue = $etapa_requisitos->etr_cod->FormValue;
		$etapa_requisitos->etr_pet_cod->CurrentValue = $etapa_requisitos->etr_pet_cod->FormValue;
		$etapa_requisitos->etr_nom->CurrentValue = $etapa_requisitos->etr_nom->FormValue;
		$etapa_requisitos->etr_obs->CurrentValue = $etapa_requisitos->etr_obs->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $etapa_requisitos;
		$sFilter = $etapa_requisitos->KeyFilter();

		// Call Row Selecting event
		$etapa_requisitos->Row_Selecting($sFilter);

		// Load SQL based on filter
		$etapa_requisitos->CurrentFilter = $sFilter;
		$sSql = $etapa_requisitos->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$etapa_requisitos->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $etapa_requisitos;
		$etapa_requisitos->etr_cod->setDbValue($rs->fields('etr_cod'));
		$etapa_requisitos->etr_pet_cod->setDbValue($rs->fields('etr_pet_cod'));
		$etapa_requisitos->etr_nom->setDbValue($rs->fields('etr_nom'));
		$etapa_requisitos->etr_obs->setDbValue($rs->fields('etr_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $etapa_requisitos;

		// Initialize URLs
		// Call Row_Rendering event

		$etapa_requisitos->Row_Rendering();

		// Common render codes for all row types
		// etr_cod

		$etapa_requisitos->etr_cod->CellCssStyle = ""; $etapa_requisitos->etr_cod->CellCssClass = "";
		$etapa_requisitos->etr_cod->CellAttrs = array(); $etapa_requisitos->etr_cod->ViewAttrs = array(); $etapa_requisitos->etr_cod->EditAttrs = array();

		// etr_pet_cod
		$etapa_requisitos->etr_pet_cod->CellCssStyle = ""; $etapa_requisitos->etr_pet_cod->CellCssClass = "";
		$etapa_requisitos->etr_pet_cod->CellAttrs = array(); $etapa_requisitos->etr_pet_cod->ViewAttrs = array(); $etapa_requisitos->etr_pet_cod->EditAttrs = array();

		// etr_nom
		$etapa_requisitos->etr_nom->CellCssStyle = ""; $etapa_requisitos->etr_nom->CellCssClass = "";
		$etapa_requisitos->etr_nom->CellAttrs = array(); $etapa_requisitos->etr_nom->ViewAttrs = array(); $etapa_requisitos->etr_nom->EditAttrs = array();

		// etr_obs
		$etapa_requisitos->etr_obs->CellCssStyle = ""; $etapa_requisitos->etr_obs->CellCssClass = "";
		$etapa_requisitos->etr_obs->CellAttrs = array(); $etapa_requisitos->etr_obs->ViewAttrs = array(); $etapa_requisitos->etr_obs->EditAttrs = array();
		if ($etapa_requisitos->RowType == EW_ROWTYPE_VIEW) { // View row

			// etr_cod
			$etapa_requisitos->etr_cod->ViewValue = $etapa_requisitos->etr_cod->CurrentValue;
			$etapa_requisitos->etr_cod->CssStyle = "";
			$etapa_requisitos->etr_cod->CssClass = "";
			$etapa_requisitos->etr_cod->ViewCustomAttributes = "";

			// etr_pet_cod
			if (strval($etapa_requisitos->etr_pet_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pet_cod` = " . ew_AdjustSql($etapa_requisitos->etr_pet_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pet_nom` FROM `proceso_etapa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$etapa_requisitos->etr_pet_cod->ViewValue = $rswrk->fields('pet_nom');
					$rswrk->Close();
				} else {
					$etapa_requisitos->etr_pet_cod->ViewValue = $etapa_requisitos->etr_pet_cod->CurrentValue;
				}
			} else {
				$etapa_requisitos->etr_pet_cod->ViewValue = NULL;
			}
			$etapa_requisitos->etr_pet_cod->CssStyle = "";
			$etapa_requisitos->etr_pet_cod->CssClass = "";
			$etapa_requisitos->etr_pet_cod->ViewCustomAttributes = "";

			// etr_nom
			$etapa_requisitos->etr_nom->ViewValue = $etapa_requisitos->etr_nom->CurrentValue;
			$etapa_requisitos->etr_nom->CssStyle = "";
			$etapa_requisitos->etr_nom->CssClass = "";
			$etapa_requisitos->etr_nom->ViewCustomAttributes = "";

			// etr_obs
			$etapa_requisitos->etr_obs->ViewValue = $etapa_requisitos->etr_obs->CurrentValue;
			$etapa_requisitos->etr_obs->CssStyle = "";
			$etapa_requisitos->etr_obs->CssClass = "";
			$etapa_requisitos->etr_obs->ViewCustomAttributes = "";

			// etr_cod
			$etapa_requisitos->etr_cod->HrefValue = "";
			$etapa_requisitos->etr_cod->TooltipValue = "";

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->HrefValue = "";
			$etapa_requisitos->etr_pet_cod->TooltipValue = "";

			// etr_nom
			$etapa_requisitos->etr_nom->HrefValue = "";
			$etapa_requisitos->etr_nom->TooltipValue = "";

			// etr_obs
			$etapa_requisitos->etr_obs->HrefValue = "";
			$etapa_requisitos->etr_obs->TooltipValue = "";
		} elseif ($etapa_requisitos->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// etr_cod
			$etapa_requisitos->etr_cod->EditCustomAttributes = "";
			$etapa_requisitos->etr_cod->EditValue = $etapa_requisitos->etr_cod->CurrentValue;
			$etapa_requisitos->etr_cod->CssStyle = "";
			$etapa_requisitos->etr_cod->CssClass = "";
			$etapa_requisitos->etr_cod->ViewCustomAttributes = "";

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `pet_cod`, `pet_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `proceso_etapa`";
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
			$etapa_requisitos->etr_pet_cod->EditValue = $arwrk;

			// etr_nom
			$etapa_requisitos->etr_nom->EditCustomAttributes = "";
			$etapa_requisitos->etr_nom->EditValue = ew_HtmlEncode($etapa_requisitos->etr_nom->CurrentValue);

			// etr_obs
			$etapa_requisitos->etr_obs->EditCustomAttributes = "";
			$etapa_requisitos->etr_obs->EditValue = ew_HtmlEncode($etapa_requisitos->etr_obs->CurrentValue);

			// Edit refer script
			// etr_cod

			$etapa_requisitos->etr_cod->HrefValue = "";

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->HrefValue = "";

			// etr_nom
			$etapa_requisitos->etr_nom->HrefValue = "";

			// etr_obs
			$etapa_requisitos->etr_obs->HrefValue = "";
		}

		// Call Row Rendered event
		if ($etapa_requisitos->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$etapa_requisitos->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $etapa_requisitos;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($etapa_requisitos->etr_pet_cod->FormValue) && $etapa_requisitos->etr_pet_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $etapa_requisitos->etr_pet_cod->FldCaption();
		}
		if (!is_null($etapa_requisitos->etr_nom->FormValue) && $etapa_requisitos->etr_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $etapa_requisitos->etr_nom->FldCaption();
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
		global $conn, $Security, $Language, $etapa_requisitos;
		$sFilter = $etapa_requisitos->KeyFilter();
		$etapa_requisitos->CurrentFilter = $sFilter;
		$sSql = $etapa_requisitos->SQL();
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

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->SetDbValueDef($rsnew, $etapa_requisitos->etr_pet_cod->CurrentValue, 0, FALSE);

			// etr_nom
			$etapa_requisitos->etr_nom->SetDbValueDef($rsnew, $etapa_requisitos->etr_nom->CurrentValue, "", FALSE);

			// etr_obs
			$etapa_requisitos->etr_obs->SetDbValueDef($rsnew, $etapa_requisitos->etr_obs->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $etapa_requisitos->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($etapa_requisitos->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($etapa_requisitos->CancelMessage <> "") {
					$this->setMessage($etapa_requisitos->CancelMessage);
					$etapa_requisitos->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$etapa_requisitos->Row_Updated($rsold, $rsnew);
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
